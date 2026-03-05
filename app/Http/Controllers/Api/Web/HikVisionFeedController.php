<?php

namespace App\Http\Controllers\Api\Web;

use App\Entities\Location\Location;
use App\Entities\User;
use App\Entities\Vehicle\Vehicle;
use App\Enums\AlertType;
use App\Enums\HikAlertComponentType;
use App\Enums\ViolationType;
use App\Helpers\ColorClusterHelper;
use App\Helpers\HikVisionImageHelper;
use App\Helpers\WebSocketClientHelper;
use App\Http\Controllers\Controller;
use App\Models\HikEventFeed;
use App\Models\VehicleManufacture;
use App\Services\ViolationResolver;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class HikVisionFeedController extends Controller
{
    public function anprAlert(Request $request)
    {
        $timestamp = now()->format('Y-m-d H:i:s');
        $logPrefix = "ANPR-ALERT | $timestamp";
        $reqParams = $request->all();

        Log::info("[$logPrefix][START] ANPR alert request received.", [
            'params' => $reqParams,
        ]);

        try {
            $events = $reqParams['params']['events'] ?? [];
            if (empty($events) || !is_array($events)) {
                Log::warning("[$logPrefix][ERROR] Invalid or missing events data.");
                return response()->json([
                    'success' => false,
                    'message' => 'Events data not found or invalid format.'
                ], 400);
            }

            Log::info("[$logPrefix][INFO] Processing " . count($events) . " event(s).");

            $resolver = app(ViolationResolver::class);
            $processedEvents = 0;
            $failedEvents = 0;

            foreach ($events as $index => $event) {
                $eventIndex = $index + 1;
                $eventPrefix = "$logPrefix | Event#$eventIndex";

                Log::info("[$eventPrefix][START] Processing event.");

                try {
                    $this->processSingleEvent($event, $reqParams, $resolver, $eventPrefix);
                    $processedEvents++;
                } catch (Exception $e) {
                    Log::error("[$eventPrefix][ERROR] Failed to process event.", [
                        'error' => $e->getMessage(),
                        'trace' => $e->getTraceAsString(),
                    ]);
                    $failedEvents++;
                    // Continue to next event
                }
            }

            Log::info("[$logPrefix][SUMMARY] Processing complete.", [
                'processed' => $processedEvents,
                'failed' => $failedEvents,
            ]);

            return response()->json([
                'status' => 'success',
                'message' => 'All events processed',
                'summary' => ['processed' => $processedEvents, 'failed' => $failedEvents]
            ], 200);
        } catch (Exception $e) {
            Log::critical("[$logPrefix][CRASH] Unhandled exception during ANPR processing.", [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            return response()->json([
                'success' => false,
                'message' => 'Unhandled exception occurred.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Process a single event: Parse, detect violations, prepare payload, and forward.
     */
    private function processSingleEvent(array $event, array $reqParams, ViolationResolver $resolver, string $eventPrefix): void
    {
        Log::debug("[$eventPrefix][DATA] Raw event data", $event);

        $parsedEvent = $this->parseEvent($event);
        Log::info("parseEvent() completed.....");
        if (!$parsedEvent) {
            throw new Exception('Failed to parse event data.');
        }

        $componentId = $parsedEvent['componentId'];

        $violationIds = $this->detectViolations($parsedEvent, $resolver, $componentId, $eventPrefix);
        Log::info("detectViolations() completed.....");
        Log::info("[$eventPrefix][INFO] Detected violation IDs: " . implode(', ', $violationIds));

        $forwardData = $this->prepareForwardPayload($parsedEvent, $violationIds, $reqParams, $componentId, $resolver, $eventPrefix);
        Log::info("prepareForwardPayload() completed.....");
        Log::info("Forward data: " . json_encode($forwardData));

        $this->forwardToCameraFeed($forwardData, $reqParams, $componentId, $eventPrefix);
        Log::info("[$eventPrefix][END] Event processed successfully.");
    }

    /**
     * Parse the event data, handling both vehicle and criminal alerts.
     */
    private function parseEvent(array $event): ?array
    {
        $attribute = json_decode($event['attribute'], true);
        if (json_last_error() !== JSON_ERROR_NONE || !$attribute) {
            Log::warning('Invalid attribute JSON in event.');
            return null;
        }

        // Handle nested JSON in diffDetail if present
        if (isset($attribute['diffDetail']) && is_string($attribute['diffDetail'])) {
            $attribute['diffDetail'] = json_decode($attribute['diffDetail'], true);
        }

        // Parse HK and THIRD details for vehicle attributes
        $hkParsed = [];
        $thirdParsed = [];
        if (!empty($attribute['hkAndTh']) && is_string($attribute['hkAndTh'])) {
            $hkAndTh = $attribute['hkAndTh'];
            preg_match('/HK:(.*),THIRD:/', $hkAndTh, $hkMatch);
            preg_match('/THIRD:(.*)$/', $hkAndTh, $thirdMatch);
            $hkValue = trim($hkMatch[1] ?? '');
            $thirdValue = trim($thirdMatch[1] ?? '');

            $hkParsed = $this->parseVehicleDetails($hkValue, 'Vehicle');
            $thirdParsed = $this->parseVehicleDetails($thirdValue, 'Deatail');

            // Skip invalid THIRD keys
            $invalidMappings = [
                'vehicleColor' => 'color',
                'vehicleType' => 'vehicleType',
                'vehicleLogo' => 'manufacturerName',
            ];
            foreach ($invalidMappings as $hkKey => $thirdKey) {
                $this->skipInvalidThirdKey($hkParsed, $thirdParsed, $hkKey, $thirdKey);
            }

            Log::info('Parsed HK and THIRD details', [
                'hk' => $hkParsed,
                'third' => $thirdParsed,
            ]);
        }

        $transInfo = isset($event['transInfo']) ? json_decode($event['transInfo'], true) : [];

        $componentId = $event['componentId'] ?? null;
        $isVehicleAlert = $componentId === HikAlertComponentType::VEHICLE_ARMING_ALERT;

        return [
            'attribute' => $attribute,
            'transInfo' => $transInfo,
            'hkParsed' => $hkParsed,
            'thirdParsed' => $thirdParsed,
            'componentId' => $componentId,
            'isVehicleAlert' => $isVehicleAlert,
            'event' => $event, // Raw event for later use
        ];
    }

    /**
     * Parse structured details from HK or THIRD strings.
     */
    private function parseVehicleDetails(string $value, string $pattern): array
    {
        $parsed = [];
        if (preg_match("/{$pattern}\((.*)\)/", $value, $matches)) {
            $inside = $matches[1];
            $parts = array_map('trim', explode(',', $inside));
            foreach ($parts as $part) {
                [$key, $rawValue] = array_map('trim', explode('=', $part, 2));
                $value = $rawValue;

                // Special handling for ValueInfo in HK
                if ($pattern === 'Vehicle' && preg_match('/ValueInfo\(value=(.*)\)/', $rawValue, $valMatch)) {
                    $value = $valMatch[1];
                }

                $parsed[$key] = $value;
            }
        }
        return $parsed;
    }

    /**
     * Skip violation if THIRD value is invalid (e.g., "NOT DEFINED").
     */
    private function skipInvalidThirdKey(array &$hkParsed, array &$thirdParsed, string $hkKey, string $thirdKey): void
    {
        if (
            !empty($hkParsed[$hkKey]) &&
            isset($thirdParsed[$thirdKey]) &&
            in_array($thirdParsed[$thirdKey], ["NOT DEFINED", ""], true) // Also handles null implicitly
        ) {
            unset($thirdParsed[$thirdKey]);
            Log::info("Violation skipped for {$hkKey} due to invalid THIRD value", [
                'hkValue' => $hkParsed[$hkKey],
                'thirdValue' => $thirdParsed[$thirdKey] ?? null,
            ]);
        }
    }

    /**
     * Detect violations based on component type and data.
     */
    private function detectViolations(array $parsedEvent, ViolationResolver $resolver, ?string $componentId, string $eventPrefix): array
    {
        $violationCodes = [];

        if ($parsedEvent['isVehicleAlert']) {
            $violationCodes = $this->detectVehicleViolations($parsedEvent, $eventPrefix);
        } else {
            // Default for criminal alerts
            $violationCodes[] = 'CRO_17_1_25';
        }

        // Resolve codes to IDs using the resolver
        $violationIds = array_values(array_unique(array_filter($resolver->resolveMany($violationCodes))));

        Log::info("[$eventPrefix] Detected and resolved violations", [
            'codes' => $violationCodes,
            'ids' => $violationIds,
        ]);

        return $violationIds;
    }

    /**
     * Detect vehicle-specific violations via Excise/AVLC API and comparisons.
     */
    private function detectVehicleViolations(array $parsedEvent, string $eventPrefix): array
    {
        $transInfo = $parsedEvent['transInfo'];
        $vehicleInfo = $this->fetchVehicleInfoFromExcise($transInfo['vehicleAlarmResult'][0]['target'][0]['vehicle']['plateNo']['value'] ?? null, $eventPrefix);
        $exciseRecords = $vehicleInfo['excise'] ?? [];
        $avlcRecords = $vehicleInfo['avlc'] ?? [];
        $cplcRecords = $vehicleInfo['cplc'] ?? [];

        $violationCodes = [];
        $plateNo = $this->formatPlateNumber($transInfo['vehicleAlarmResult'][0]['target'][0]['vehicle']['plateNo']['value'] ?? null);

        // AFR unregistered check
        if ($plateNo && preg_match('/^AFR[- ]?\d{4}$/i', $plateNo) && empty($exciseRecords)) {
            $violationCodes[] = 'NOT_REGISTERED_AFR';
        }

        // Vehicle type mismatch
        $eventVehicleType = $transInfo['vehicleAlarmResult'][0]['target'][0]['vehicle']['vehicleType']['value'] ?? null;
        $exciseVehicleType = ($exciseRecords[0] ?? [])['vehicleType'] ?? null;
        if ($eventVehicleType && $exciseVehicleType && strcasecmp($eventVehicleType, $exciseVehicleType) !== 0) {
            $violationCodes[] = 'TYPE_MISMATCHED';
            Log::notice("Vehicle type mismatch", ['event' => $eventVehicleType, 'excise' => $exciseVehicleType]);
        }

        // Color mismatch or not in DB
        $eventColor = $transInfo['vehicleAlarmResult'][0]['target'][0]['vehicle']['color']['value'] ?? null;
        $exciseColor = ($exciseRecords[0] ?? [])['color'] ?? null;
        if ($eventColor && $exciseColor) {
            $eventCluster = ColorClusterHelper::getActualColor($eventColor);
            $exciseCluster = ColorClusterHelper::getActualColor($exciseColor);
            if (strcasecmp($exciseColor, 'NOT DEFINED') === 0) {
                $violationCodes[] = 'NOT_IN_DB_PROVINCIAL';
            } elseif ($eventCluster !== $exciseCluster) {
                $violationCodes[] = 'COLOR_MISMATCHED';
            } else {
                $violationCodes[] = 'NOT_IN_DB_PROVINCIAL'; // Fallback even on match?
            }
            Log::notice("Color check", [
                'event' => $eventColor,
                'excise' => $exciseColor,
                'event_cluster' => $eventCluster,
                'excise_cluster' => $exciseCluster,
            ]);
        }

        // Manufacturer mismatch
        $eventManufacture = $parsedEvent['hkParsed']['vehicleLogo'] ?? null;
        $exciseManufacture = ($exciseRecords[0] ?? [])['manufacturerName'] ?? null;
        if ($eventManufacture && $exciseManufacture && strcasecmp($eventManufacture, $exciseManufacture) !== 0) {
            $violationCodes[] = 'MADE_MISMATCHED';
            Log::notice("Manufacturer mismatch", ['event' => $eventManufacture, 'excise' => $exciseManufacture]);
        }

        // AVLC Crime check
        if (!empty($avlcRecords)) {
            $record = $avlcRecords[0];
            $crime = strtoupper(trim($record['Crime'] ?? ''));
            $statusRaw = trim((string) ($record['Status'] ?? ''));
            $status = strtolower($statusRaw);

            if (strpos($status, 'recover') !== false) {
                Log::notice("AVLC recovered vehicle — skipping", ['status' => $statusRaw]);
            } else {
                $isPendingLike = empty($status) || strpos($status, 'pend') !== false || strpos($status, 'open') !== false || strpos($status, 'in progress') !== false;
                if ($isPendingLike) {
                    $crimeMapping = [
                        'STOLEN' => 'STOLEN',
                        'BURNT' => 'BURNT',
                        'SNATCHED' => 'SNATCHED',
                    ];
                    $violationCodes[] = $crimeMapping[$crime] ?? (!empty($crime) ? 'WANTED' : null);
                    if (!empty($crime)) {
                        Log::notice("AVLC crime violation", ['crime' => $crime, 'status' => $statusRaw]);
                    }
                } else {
                    Log::info("AVLC non-pending status — skipping", ['status' => $statusRaw]);
                }
            }
        }

        // Government vehicle check
        if (!empty($plateNo) && preg_match('/^(SP)/i', $plateNo)) {
            $violationCodes[] = 'GOVERNMENT_ARMING';
            Log::info("Government vehicle violation", ['plate' => $plateNo]);
        }

        // Fallbacks
        $hasData = !empty($exciseRecords) || !empty($avlcRecords);
        if (empty($violationCodes)) {
            if ($hasData) { // Assuming API was called successfully but no data
                $violationCodes[] = 'NOT_IN_DB_PROVINCIAL';
                Log::info('No records found — NOT_IN_DB_PROVINCIAL');
            } else {
                $violationCodes[] = 'EXCISE_AVLC_SERVICE_DOWN';
                Log::warning('Service down — EXCISE_AVLC_SERVICE_DOWN');
            }
        }

        return array_filter($violationCodes); // Remove nulls
    }

    /**
     * Fetch vehicle info from Excise API.
     */
    private function fetchVehicleInfoFromExcise(?string $plateNo, string $eventPrefix): array
    {
        if (empty($plateNo)) {
            return [];
        }

        $formattedPlateNo = $this->formatPlateNumber($plateNo);
        $cacheKey = "excise_failed_{$formattedPlateNo}";

        // Agar recent failure cached hai to skip
        if (Cache::has($cacheKey)) {
            Log::info("[$eventPrefix] Skipping Excise call – recent failure cached", ['regNo' => $formattedPlateNo]);
            return [];
        }

        Log::info("Starting Excise API check", ['regNo' => $formattedPlateNo]);

        try {
            $response = Http::timeout(8)                // fast fail
                ->connectTimeout(4)
                ->withHeaders(['Accept' => 'application/json'])
                ->withoutVerifying()
                ->get(url('/api/get/excise/vehicle-info'), ['regNo' => $formattedPlateNo]);

            if ($response->successful()) {
                Cache::forget($cacheKey); // success → cache clear
                $data = $response->json() ?? [];
                Log::debug("Excise API data", $data);
                return $data['data'] ?? [];
            }

            throw new Exception("HTTP {$response->status()}: " . $response->body());
        } catch (\Throwable $e) {
            // 3 minute cache negative result
            Cache::put($cacheKey, true, now()->addMinutes(3));

            Log::error("Excise API failed", [
                'regNo' => $formattedPlateNo,
                'error' => $e->getMessage(),
            ]);

            return [];
        }
    }

    /**
     * Format plate number (e.g., ABC123 -> ABC-123).
     */
    private function formatPlateNumber(?string $plateNo): ?string
    {
        if (empty($plateNo)) {
            return null;
        }
        return preg_replace('/^([A-Za-z]+)(\d+)$/', '$1-$2', $plateNo);
    }

    /**
     * Prepare payload for forwarding to /admin/violations/create.
     */
    private function prepareForwardPayload(array $parsedEvent, array $violationIds, array $reqParams, string $componentId, ViolationResolver $resolver, string $eventPrefix): array
    {
        $isVehicleAlert = $parsedEvent['isVehicleAlert'];
        $transInfo = $parsedEvent['transInfo'];
        $attribute = $parsedEvent['attribute'];
        $event = $parsedEvent['event'];
        $hkParsed = $parsedEvent['hkParsed'];

        $violationDetails = $this->getViolationNames($violationIds); // Implode names for logging/response
        $defaultViolationId = $isVehicleAlert ? $resolver->resolve('NOT_IN_DB_PROVINCIAL') : $resolver->resolve('CRO_17_1_25');
        $finalViolationIds = !empty($violationIds) ? $violationIds : [$defaultViolationId];

        if ($isVehicleAlert) {
            $plateNo = $parsedEvent['transInfo']['vehicleAlarmResult'][0]['target'][0]['vehicle']['plateNo']['value'] ?? null;
            $vehicleData = $this->fetchVehicleInfoFromExcise($plateNo, $eventPrefix);   // sirf yahan call

            $exciseRecords = $vehicleData['excise']   ?? [];
            $avlcRecords   = $vehicleData['avlc']     ?? [];
            $cplcRecords   = $vehicleData['cplc']     ?? [];

            $vehicleInfo = $exciseRecords[0] ?? [];
            $avlcInfo    = $avlcRecords[0]   ?? [];
            $cplcInfo    = $cplcRecords;     // already array

            // Image paths handling (condense based on env)
            $imageHelper = new HikVisionImageHelper();
            $isLocal = env('IS_FROM_LOCALSTORAGE');
            $isHik = env('IS_FROM_HIKSTORAGE');
            $snappedPicUrl = $event['snappedPicUrl'] ?? null;
            $numPlatePicUrl = $transInfo['vehicleAlarmResult'][0]['targetAttrs']['platePicUrl'] ?? null;

            $payloadImages = $this->prepareImagePaths($snappedPicUrl, $numPlatePicUrl, $isLocal, $isHik, $imageHelper, 'vehicle', 'Num_Plate');

            return [
                'component_id' => HikAlertComponentType::VEHICLE_ARMING_ALERT,
                'alert_type_id' => AlertType::VECHILCE,
                'violation_ids' => $finalViolationIds,
                'camera_index_code' => $transInfo['vehicleAlarmResult'][0]['targetAttrs']['cameraIndexCode'] ?? null,
                'anpr_snapped_dt' => Carbon::parse($event['happenTime'] ?? now())->format('Y-m-d\TH:i:s'),
                'anpr_vehicle_speed' => $transInfo['vehicleAlarmResult'][0]['targetAttrs']['vehicleSpeed'] ?? null,
                'anpr_vehicle_numplate' => $transInfo['vehicleAlarmResult'][0]['target'][0]['vehicle']['plateNo']['value'] ?? null,
                'anpr_vehicle_type' => $transInfo['vehicleAlarmResult'][0]['target'][0]['vehicle']['vehicleType']['value'] ?? null,
                'anpr_vehicle_color' => $transInfo['vehicleAlarmResult'][0]['target'][0]['vehicle']['vehicleColor']['value'] ?? null,
                'anpr_vehicle_manufacturer' => $hkParsed['vehicleLogo'] ?? null,
                'anpr_vehicle_model' => $transInfo['vehicleAlarmResult'][0]['target'][0]['vehicle']['vehicleModel']['value'] ?? null,
                'anpr_violation_details' => $violationDetails,
                'anpr_reference_location_id' => $event['srcName'] ?? null,
                'anpr_reference_camera_id' => $transInfo['vehicleAlarmResult'][0]['targetAttrs']['cameraName'] ?? null,
                // Spread image paths
                ...$payloadImages['snapped'],
                ...$payloadImages['numplate'],
                // Excise/AVLC data
                'ex_book_number' => $vehicleInfo['bookNumber'] ?? null,
                'ex_registration_date' => $vehicleInfo['registrationDate'] ?? null,
                'ex_latest_tax_paid' => $vehicleInfo['lastTaxPaid'] ?? null,
                'ex_chassis_number' => $vehicleInfo['chassisNumber'] ?? null,
                'ex_manufacturer_name' => $vehicleInfo['manufacturerName'] ?? null,
                'ex_engine_number' => $vehicleInfo['engineNumber'] ?? null,
                'ex_model_year' => $vehicleInfo['modelYear'] ?? null,
                'ex_color' => $vehicleInfo['color'] ?? null,
                'ex_anpr_vehicle_type' => $vehicleInfo['vehicleType'] ?? null,
                'ex_owner_name' => $vehicleInfo['ownerName'] ?? null,
                'ex_owner_address' => $vehicleInfo['ownerAddress'] ?? null,
                'ex_owner_mobile_number' => $vehicleInfo['ownerMobileNumber'] ?? null,
                'ex_owner_type' => $vehicleInfo['ownerType'] ?? null,
                'ex_cplc_status' => $vehicleInfo['cplcStatus'] ?? null,
                'avlc_crime' => $avlcInfo['Crime'] ?? null,
                'avlc_status' => $avlcInfo['Status'] ?? null,
                'avlc_fir_num' => $avlcInfo['FirNo'] ?? null,
                'avlc_fir_date' => $avlcInfo['FirDate'] ?? null,
                'avlc_police_station' => $avlcInfo['PoliceStation'] ?? null,
                'avlc_registration_num' => $avlcInfo['RegNo'] ?? null,
            ];
        } else {
            // Criminal alert payload
            $alarmHumans = $attribute['alarmHumans'] ?? [];
            foreach ($alarmHumans as &$human) {
                $human['similarity'] = $human['similarity'] * 100;
            }
            usort($alarmHumans, fn($a, $b) => $b['similarity'] <=> $a['similarity']);
            $highestSimilarityHuman = $alarmHumans[0] ?? [];
            $highestSimilarityHuman['similarity'] = intval($highestSimilarityHuman['similarity']) . '%';

            $imageHelper = new HikVisionImageHelper();
            $facePicUrl = $attribute['facePicUrl'] ?? null;
            $bkgPicUrl = $attribute['bkgPicUrl'] ?? null;
            $refPicUrl = $highestSimilarityHuman['facePicUrl'] ?? null;

            $payloadImages = $this->prepareCroImagePaths($facePicUrl, $refPicUrl, $bkgPicUrl, env('IS_FROM_LOCALSTORAGE'), $imageHelper);

            return [
                'component_id' => HikAlertComponentType::CRIMINAL_ARMING_ALERT,
                'alert_type_id' => AlertType::CRIMINAL,
                'violation_ids' => $finalViolationIds,
                'cro_id' => $highestSimilarityHuman['certificateNumber'] ?? null,
                'cro_criminal_name' => $attribute['humanName'] ?? null,
                'camera_index_code' => $attribute['cameraIndexCode'] ?? null,
                'cro_similarity' => $highestSimilarityHuman['similarity'] ?? null,
                // Spread CRO images
                ...$payloadImages,
                'cro_age' => $attribute['age'] ?? null,
                'cro_gender' => $attribute['gender'] ?? null,
                'cro_details' => $event['remark'] ?? null,
                'anpr_snapped_dt' => Carbon::parse($event['happenTime'] ?? now())->format('Y-m-d\TH:i:s'),
                'anpr_violation_details' => 'FR Violation detected',
                'anpr_reference_location_id' => $event['srcName'] ?? null,
                'anpr_reference_camera_id' => $attribute['cameraName'] ?? null,
                'anpr_numplate_photo_path' => null, // No plate for criminal
            ];
        }
    }

    /**
     * Prepare image paths based on storage config.
     */
    private function prepareImagePaths(?string $snappedUrl, ?string $plateUrl, bool $isLocal, bool $isHik, HikVisionImageHelper $helper, string $snappedType, string $plateType): array
    {
        $payload = [];
        if ($isLocal) {
            $payload['anpr_snapped_photo_path'] = $snappedUrl ? '/' . $helper->downloadFullImagePathToLocal($snappedUrl, $snappedType) : null;
            $payload['anpr_numplate_photo_path'] = $plateUrl ? '/' . $helper->downloadNumPlateImagePathToLocal($plateUrl, $plateType) : null;
            $payload['anpr_snapped_photo_path_origin'] = null;
            $payload['anpr_numplate_photo_path_origin'] = null;
        } elseif ($isHik) {
            $payload['anpr_snapped_photo_path'] = $snappedUrl;
            $payload['anpr_numplate_photo_path'] = $plateUrl;
            // No origins
        } else {
            $payload['anpr_snapped_photo_path'] = $snappedUrl;
            $payload['anpr_numplate_photo_path'] = $plateUrl;
            $payload['anpr_snapped_photo_path_origin'] = $snappedUrl;
            $payload['anpr_numplate_photo_path_origin'] = $plateUrl;
        }
        return ['snapped' => array_slice($payload, 0, 2), 'numplate' => array_slice($payload, 2)]; // Split for spreading
    }

    /**
     * Prepare CRO-specific image paths.
     */
    private function prepareCroImagePaths(?string $faceUrl, ?string $refUrl, ?string $bkgUrl, bool $isLocal, HikVisionImageHelper $helper): array
    {
        $payload = [];
        if ($isLocal) {
            $payload['cro_snapped_photo_path'] = $faceUrl ? '/' . $helper->downloadSnappedPicImagePathToLocalForCro($faceUrl, 'cro_snapped') : null;
            $payload['cro_reference_photo_path'] = $refUrl ? '/' . $helper->downloadReferencePicImagePathToLocalForCro($refUrl, 'cro_reference') : null;
            $payload['anpr_snapped_photo_path'] = $bkgUrl ? '/' . $helper->downloadCapturedCroFullPicPathToLocal($bkgUrl, 'capturedCroFullPicUrl') : null;
            // Add origins as null if needed
        } else {
            // Direct URLs for non-local
            $payload['cro_snapped_photo_path'] = $faceUrl;
            $payload['cro_reference_photo_path'] = $refUrl;
            $payload['cro_snapped_photo_path_origin'] = $faceUrl;
            $payload['cro_reference_photo_path_origin'] = $refUrl;
            $payload['anpr_snapped_photo_path'] = $bkgUrl;
            $payload['anpr_snapped_photo_path_origin'] = $bkgUrl;
        }
        return $payload;
    }

    /**
     * Get comma-separated violation names for logging/response.
     */
    private function getViolationNames(array $violationIds): string
    {
        if (empty($violationIds)) {
            return '';
        }
        return DB::table('lookup_violation_types')
            ->whereIn('id', $violationIds)
            ->pluck('name')
            ->implode(',');
    }

    /**
     * Forward payload to /admin/violations/create and log response.
     */
    private function forwardToCameraFeed(array $forwardData, array $reqParams, string $componentId, string $eventPrefix): void
    {
        Log::info('Forwarding to /admin/violations/create', [
            'componentId' => $componentId,
            'payload_summary' => array_keys($forwardData), // Avoid logging full payload for brevity
        ]);

        try {
            $response = Http::post(url('/admin/violations/create'), $forwardData);

            if ($response->failed()) {
                throw new Exception("HTTP {$response->status()}: {$response->body()}");
            }

            Log::info('Forwarded successfully', [
                'componentId' => $componentId,
                'status' => $response->status(),
            ]);

            // Log success to HikEventFeed
            HikEventFeed::create([
                'hik_feed' => json_encode($reqParams),
                'cad_request_body' => json_encode($forwardData),
                'cad_response_body' => $response->body(),
                'cad_response_code' => $response->status(),
            ]);
        } catch (Exception $e) {
            Log::error('Forward failed', [
                'componentId' => $componentId,
                'error' => $e->getMessage(),
            ]);

            // Log failure to HikEventFeed
            HikEventFeed::create([
                'hik_feed' => json_encode($reqParams),
                'cad_request_body' => json_encode($forwardData),
                'cad_response_body' => $e->getMessage(),
                'cad_response_code' => $e->getCode() ?: 500,
            ]);

            throw $e; // Re-throw to handle in caller
        }
    }
    public function getExciseVehicleInfo(Request $request)
    {
        $request->validate([
            'regNo' => 'required|string',
        ]);
        $regNo = $request->regNo;
        $url = env('EXCISE_VM_API'); // e.g. http://10.0.3.210/safecity-api/public/api/get/vehicle-info/excise/within/url
        try {
            Log::info('Vehicle Info API from 210 called', [
                'regNo' => $regNo,
                'endpoint' => $url,
                'timestamp' => now()->toDateTimeString(),
            ]);
            $response = Http::withHeaders([
                'Accept' => 'application/json',
            ])
                ->withoutVerifying()
                ->get($url, ['regNo' => $regNo]);
            $status = $response->status();
            $body = $response->json() ?? [];
            Log::info('Middleware API response received', [
                'status' => $status,
                'response' => $body,
            ]);
            return response()->json([
                'data' => $body,
            ]);
        } catch (Exception $e) {
            Log::error('Middleware API call failed', [
                'regNo' => $regNo,
                'error' => $e->getMessage(),
            ]);
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch Middelware API vehicle info. Please try again later.',
            ], 500);
        }
    }
    public function getExciseVehicleData(Request $request)
    {
        try {
            Log::info('ðŸš¦ [Middleware API] Vehicle Info request received', [
                'regNo' => $request->regNo,
                'timestamp' => now()->toDateTimeString(),
            ]);
            $request->validate([
                'regNo' => 'required|string'
            ]);
            // API URLs from .env
            $exciseUrl = env('EXCISE_API_URL');
            $avlcUrl = env('AVLC_API_URL');
            $cplcUrl = env('CPLC_API_URL');
            Log::info('ðŸ”— [Middleware API] External API URLs', [
                'exciseUrl' => $exciseUrl,
                'avlcUrl' => $avlcUrl,
                'cplcUrl' => $cplcUrl,
            ]);
            // Common headers
            $headers = [
                'Accept' => 'application/json',
                'Accept-Encoding' => 'gzip',
                'Authorization' => 'Basic c2luZGhwb2xpY2U6TWQxOTZBTHAyQUY2dHlXag==',
            ];
            // --- Excise API ---
            $exciseResponse = [];
            try {
                $start = microtime(true);
                $exciseResponse = $this->fetchExciseData($exciseUrl, $headers, $request->regNo);
                $duration = round(microtime(true) - $start, 2);
                Log::info('[Middleware API] Excise API Response', [
                    'regNo' => $request->regNo,
                    'duration' => "{$duration}s",
                    'response_sample' => substr(json_encode($exciseResponse), 0, 500),
                ]);
            } catch (\Throwable $e) {
                Log::error('[Middleware API] Excise API failed', [
                    'regNo' => $request->regNo,
                    'url' => $exciseUrl,
                    'error' => $e->getMessage(),
                ]);
                $exciseResponse = [];
            }
            // --- AVLC API ---
            $avlcResponse = [];
            try {
                $regNoWithoutHyphen = str_replace('-', '', $request->regNo);
                Log::info("[Middleware API] Formatted Registration No", [
                    'original' => $request->regNo,
                    'withoutHyphen' => $regNoWithoutHyphen,
                ]);
                $start = microtime(true);
                $avlcResponse = Http::asForm()
                    ->withHeaders([
                        'api_key' => env('AVLC_API_KEY'),
                        'secret_key' => env('AVLC_SECRET_KEY'),
                        'Content-Type' => 'application/x-www-form-urlencoded',
                    ])
                    ->withoutVerifying()
                    ->timeout(10) // 10s timeout
                    ->post($avlcUrl, [
                        'type' => 1, // registration number search
                        'input' => $regNoWithoutHyphen,
                    ])
                    ->json();
                $duration = round(microtime(true) - $start, 2);
                Log::info('âœ… [Middleware API] AVLC API Response', [
                    'regNo' => $request->regNo,
                    'duration' => "{$duration}s",
                    'response_sample' => substr(json_encode($avlcResponse), 0, 500),
                ]);
            } catch (\Throwable $e) {
                Log::error('[Middleware API] AVLC API failed', [
                    'regNo' => $request->regNo,
                    'url' => $avlcUrl,
                    'error' => $e->getMessage(),
                ]);
                $avlcResponse = [];
            }
            // --- CPLC API (future use) ---
            $cplcResponse = []; // Placeholder
            Log::info('[Middleware API] Final consolidated response prepared', [
                'regNo' => $request->regNo,
                'excise_count' => count($exciseResponse['data'] ?? []),
                'avlc_count' => count($avlcResponse['data'] ?? []),
                'cplc_count' => count($cplcResponse['data'] ?? []),
            ]);
            Log::info("Response of Excise");
            // Log::info($exciseResponse['data']);
            Log::info("Response of AVLC");
            Log::info($avlcResponse['data']);
            return response()->json([
                'excise' => $exciseResponse['data'] ?? [],
                'avlc' => $avlcResponse['data'] ?? [],
                'cplc' => $cplcResponse['data'] ?? [],
            ]);
        } catch (\Throwable $e) {
            Log::error('[Middleware API] Vehicle Info failed at root level', [
                'regNo' => $request->regNo ?? null,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch vehicle info. Please try again later.',
            ], 500);
        }
    }
    public function getVehicleVerificationData(Request $request)
    {
        // Validate request
        $request->validate([
            'regNo' => 'required|string',
            //'exciseLive' => 'nullable|boolean',
            //'avlc' => 'nullable|boolean',
        ]);
        $regNo = $request->input('regNo');
        Log::info("regNo for Vehicle Verification Data on 209: {$regNo}");
        $url = env('EXCISE_VM_API'); // Middleware endpoint
        try {
            // Incoming log
            Log::info('ðŸš— [Main API] Vehicle Verification Data called', [
                'regNo' => $regNo,
                'endpoint' => $url,
                'timestamp' => now()->toDateTimeString(),
            ]);
            $start = microtime(true);
            // Call Middleware API with timeout
            /*$response = Http::withHeaders([
                'Accept' => 'application/json',
            ])
                ->withoutVerifying()
                ->timeout(10) // 10s timeout
            ->get($url, ['regNo' => $regNo]);*/
            $response = Http::withHeaders([
                'Accept' => 'application/json',
            ])
                ->withoutVerifying()
                ->get(url('/api/get/excise/vehicle-info'), [
                    'regNo' => $regNo,
                ]);
            Log::info("response");
            Log::info($response);
            $duration = round(microtime(true) - $start, 2);
            $status = $response->status();
            $body = $response->json() ?? [];
            // Log Middleware API response
            Log::info('âœ… [Main API] Middleware API response received', [
                'regNo' => $regNo,
                'status' => $status,
                'duration' => "{$duration}s",
                'response_sample' => substr(json_encode($body), 0, 500), // log sample only
            ]);
            // return response()->json($body);
            return response()->json($body['data']);
            /* return response()->json([
                'data' => $body,
        ]);*/
        } catch (Exception $e) {
            Log::error('âŒ [Main API] Middleware API call failed', [
                'regNo' => $regNo,
                'endpoint' => $url,
                'error' => $e->getMessage(),
            ]);
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch Middleware API vehicle info. Please try again later.',
            ], 500);
        }
    }
    private function fetchExciseData(string $url, array $headers, string $regNo): ?array
    {
        foreach (['2w', '4w'] as $db) {
            Log::info("Calling Excise API for DB: {$db}");
            $response = Http::withHeaders($headers)
                ->withoutVerifying()
                ->timeout(10)
                ->get($url, [
                    'DB' => $db,
                    'regNo' => $regNo,
                ])
                ->json();
            Log::info("Excise Response ({$db})", $response ?? []);
            // Only return if actual data is found
            if (!empty($response['data'])) {
                Log::info("Excise API Final Response (DB {$db})", $response);
                return $response;
            }
        }
        Log::warning("Excise API: No valid data found for {$regNo} in both 2W & 4W");
        return null;
    }
}
