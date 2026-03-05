<?php

namespace App\Jobs;

use App\Enums\AlertType;
use App\Enums\HikAlertComponentType;
use App\Enums\ViolationType;
use App\Helpers\ColorClusterHelper;
use App\Helpers\HikVisionImageHelper;
use App\Models\HikEventFeed;
use Carbon\Carbon;
use Exception;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ProcessAnprAlertJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $event;
    /**
     * Create a new job instance.
     */
    public function __construct($event)
    {
        $this->event = $event;
    }

    /**
     * Execute the job.
     */
    /* public function handle(): void
    {
        $timestamp = now()->format('Y-m-d H:i:s');
        $logPrefix = "ANPR-ALERT-JOB | $timestamp";
        $event = $this->event;

        Log::info("[$logPrefix][START] Processing ANPR alert event.", ['event' => $event]);

        try {
            // 🔹 Your existing logic goes here (Excise API, violation checks, etc.)
            // Essentially, copy from inside the `foreach ($events as $event)` in your old code
            // until just before sending to cameraFeed endpoint.

            // Example: simplified version
            $componentId = $event['componentId'] ?? null;
            if ($componentId == HikAlertComponentType::VEHICLE_ARMING_ALERT) {
                Log::info("[$logPrefix] Vehicle arming alert detected. Running checks...");

                // Example logic: process ANPR, call Excise API, etc.
                // (reuse your same logic but now self-contained here)

                // Example for Excise call:
                // $formattedPlateNo = 'ABC-123';
                // $exciseResponse = Http::get(url('/api/get/excise/vehicle-info'), ['regNo' => $formattedPlateNo]);
                // Log::info("Excise API response", $exciseResponse->json());

            } elseif ($componentId == HikAlertComponentType::CRIMINAL_ARMING_ALERT) {
                Log::info("[$logPrefix] Criminal arming alert detected. Processing CRO...");
            }

            // 🔹 Final stage: forward to cameraFeed endpoint
            // Http::post(url('/admin/violations/create'), $forwardData);

            Log::info("[$logPrefix][END] Event processed successfully.");

        } catch (Exception $e) {
            Log::error("[$logPrefix][ERROR] Failed to process ANPR alert event.", [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'event' => $this->event
            ]);
        }
    } */
    public function handle()
    {
        $timestamp = now()->format('Y-m-d H:i:s');
        $logPrefix = "ANPR-JOB | $timestamp";
        $event = $this->event;

        try {
            Log::info("[$logPrefix] Processing ANPR Event", [
                'event' => $event,
                'eventId' => $event['eventId'] ?? null,
                'plate' => $event['eventObjectiveIndexCode'] ?? null,
                'camera' => $event['srcName'] ?? null,
            ]);

            // Parse and handle alert data
            $plateNo = $event['eventObjectiveIndexCode'] ?? 'UNKNOWN';
            $eventId = $event['eventId'] ?? null;
            $camera = $event['srcName'] ?? null;
            $firstEvent = $event ?? null;

            try {
                Log::info("Processing event: " . json_encode($firstEvent, JSON_PRETTY_PRINT));

                // Decode `attribute` JSON from the first event
                $attribute = json_decode($firstEvent['attribute'], true);
                Log::info("Decoded attribute: " . json_encode($attribute, JSON_PRETTY_PRINT));
                if (isset($attribute['diffDetail']) && is_string($attribute['diffDetail'])) {
                    $attribute['diffDetail'] = json_decode($attribute['diffDetail'], true);
                }

                $violationsDetected = [];
                $thirdParsed = [];
                $hkParsed = [];
                if (!empty($attribute['hkAndTh']) && is_string($attribute['hkAndTh'])) {
                    $hkAndTh = $attribute['hkAndTh'];

                    preg_match('/HK:(.*),THIRD:/', $hkAndTh, $hkMatch);
                    preg_match('/THIRD:(.*)$/', $hkAndTh, $thirdMatch);

                    $hkValue = $hkMatch[1] ?? null;
                    $thirdValue = $thirdMatch[1] ?? null;

                    Log::info("HK and THIRD parsed", [
                        'hkValue' => $hkValue,
                        'thirdValue' => $thirdValue
                    ]);
                    if (preg_match('/Deatail\((.*)\)/', $thirdValue, $matches)) {
                        $inside = $matches[1];
                        $parts = array_map('trim', explode(',', $inside));
                        foreach ($parts as $part) {
                            [$key, $value] = array_map('trim', explode('=', $part, 2));
                            $thirdParsed[$key] = $value;
                        }
                    }

                    if (preg_match('/Vehicle\((.*)\)/', $hkValue, $matches)) {
                        $inside = $matches[1];
                        $parts = array_map('trim', explode(',', $inside));
                        foreach ($parts as $part) {
                            [$key, $value] = array_map('trim', explode('=', $part, 2));

                            if (preg_match('/ValueInfo\(value=(.*)\)/', $value, $valMatch)) {
                                $value = $valMatch[1];
                            }

                            $hkParsed[$key] = $value;
                        }
                    }
                    function skipInvalidThirdKey(array &$hkParsed, array &$thirdParsed, string $key, string $thirdKey = null)
                    {
                        $thirdKey = $thirdKey ?? $key;

                        if (
                            !empty($hkParsed[$key]) &&
                            isset($thirdParsed[$thirdKey]) &&
                            (
                                $thirdParsed[$thirdKey] === "NOT DEFINED" ||
                                $thirdParsed[$thirdKey] === "" ||
                                is_null($thirdParsed[$thirdKey])
                            )
                        ) {
                            unset($thirdParsed[$thirdKey]);
                            Log::info("Violation skipped for {$key} due to invalid THIRD value", [
                                'hkValue' => $hkParsed[$key],
                                'thirdValue' => $thirdParsed[$thirdKey] ?? null
                            ]);
                        }
                    }


                    skipInvalidThirdKey($hkParsed, $thirdParsed, 'vehicleColor', 'color');
                    skipInvalidThirdKey($hkParsed, $thirdParsed, 'vehicleType', 'vehicleType');
                    skipInvalidThirdKey($hkParsed, $thirdParsed, 'vehicleLogo', 'manufacturerName');

                    // Logs
                    Log::info("Parsed HK details", $hkParsed);
                    Log::info("Parsed THIRD details", $thirdParsed);
                    $vehicleManufactureName = $hkParsed['vehicleLogo'] ?? null;
                    $anprVehicleColor = $hkParsed['vehicleColor'] ?? null;
                    $anprVehicleColor = $hkParsed['vehicleColor'] ?? null;
                }

                if (!$attribute) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Invalid attribute JSON.'
                    ], 200);
                }

                $componentId = null;
                $alarmHumans = null;

                // First try VEHICLE_ARMING_ALERT
                if (isset($firstEvent['componentId']) && $firstEvent['componentId'] === HikAlertComponentType::VEHICLE_ARMING_ALERT) {
                    $componentId = HikAlertComponentType::VEHICLE_ARMING_ALERT;
                    Log::info("Trying VEHICLE_ARMING_ALERT");
                    Log::info("Alarm for VEHICLE: " . json_encode($alarmHumans, JSON_PRETTY_PRINT));
                    Log::info("Component ID: " . $componentId);
                    $transInfo = isset($firstEvent['transInfo']) ? json_decode($firstEvent['transInfo'], true) : [];
                    $anprVehicleNumber = $transInfo['vehicleAlarmResult'][0]['target'][0]['vehicle']['plateNo']['value'] ?? null;
                    Log::info("ANPR Vehicle Number: " . $anprVehicleNumber);

                    $formattedPlateNo = null;
                    if (!empty($anprVehicleNumber)) {
                        $formattedPlateNo = preg_replace('/^([A-Za-z]+)(\d+)$/', '$1-$2', $anprVehicleNumber);
                        Log::info("ANPR Vehicle Number formatted: " . $formattedPlateNo);
                    }
                    Log::info("ANPR Vehicle Number formatted Inside the FirstEvent ComponentId condition: " . $formattedPlateNo);
                    try {
                        Log::info("Starting Excise API check", ['regNo' => $formattedPlateNo]);

                        // Call Excise API
                        $exciseResponse = Http::withHeaders([
                            'Accept' => 'application/json',
                        ])
                            ->withoutVerifying()
                            ->get(url('/api/get/excise/vehicle-info'), [
                                'regNo' => $formattedPlateNo,
                            ]);

                        Log::info("Excise API HTTP Status", ['status' => $exciseResponse->status()]);



                        // Log::info("Final Vehicle Violations", $responsePayload);
                        $exciseData = $exciseResponse->json() ?? [];
                        Log::debug("Excise API Raw Response", $exciseData);

                        // Extract records safely (ignore if not available)
                        $exciseRecords = !empty($exciseData['data']['excise']) && is_array($exciseData['data']['excise']) ? $exciseData['data']['excise'] : [];

                        $avlcRecords = !empty($exciseData['data']['avlc']) && is_array($exciseData['data']['avlc']) ? $exciseData['data']['avlc'] : [];

                        $cplcRecords = !empty($exciseData['data']['cplc']) && is_array($exciseData['data']['cplc']) ? $exciseData['data']['cplc'] : [];

                        Log::info("Parsed Data Counts", [
                            'excise_count' => count($exciseRecords),
                            'avlc_count' => count($avlcRecords),
                            'cplc_count' => count($cplcRecords),
                        ]);

                        // Vehicle info from Excise (if available)
                        $vehicleInfo = !empty($exciseRecords) ? $exciseRecords[0] : [];
                        Log::info("Vehicle Info from Excise", $vehicleInfo);

                        // Vehicle info from AVLC (if available)
                        $vehicleAvlcInfo = !empty($avlcRecords) ? $avlcRecords[0] : [];
                        $vehicleCplcInfo = $cplcRecords;

                        // Violations array
                        $vehicleViolations = [];

                        // Plate number check
                        $plateNo = $formattedPlateNo ?? null;
                        if (
                            $plateNo &&
                            preg_match('/^AFR[- ]?\d{4}$/i', $plateNo) &&
                            empty($exciseRecords) // excise record NA ho
                        ) {
                            $vehicleViolations[] = ViolationType::VIOLATION_NOT_REGISTERED_AFR;
                            Log::notice("AFR plate detected with no excise record, marking as not registered", [
                                'plateNo' => $plateNo,
                            ]);
                        }

                        // Vehicle type mismatch (only if both exist)
                        $eventVehicleType = $transInfo['vehicleAlarmResult'][0]['target'][0]['vehicle']['vehicleType']['value'] ?? null;
                        $exciseVehicleType = $vehicleInfo['vehicleType'] ?? null;
                        if ($eventVehicleType && $exciseVehicleType && strcasecmp($eventVehicleType, $exciseVehicleType) !== 0) {
                            $vehicleViolations[] = ViolationType::ANPR_VEHICLE_TYPE_MISMATCHED;
                            $vehicleViolations[] = ViolationType::EXCISE;
                            Log::notice("Vehicle type mismatch detected", [
                                'event' => $eventVehicleType,
                                'excise' => $exciseVehicleType,
                            ]);
                        }

                        // Color mismatch (only if both exist)
                        $eventColor = $transInfo['vehicleAlarmResult'][0]['target'][0]['vehicle']['color']['value'] ?? null;
                        $exciseColor = $vehicleInfo['color'] ?? null;

                        if ($eventColor && $exciseColor) {
                            $eventCluster = ColorClusterHelper::getActualColor($eventColor);
                            $exciseCluster = ColorClusterHelper::getActualColor($exciseColor);

                            if (strcasecmp($exciseColor, 'NOT DEFINED') === 0) {
                                $vehicleViolations[] = ViolationType::EXCISE;
                                Log::notice("Excise color not defined", [
                                    'event' => $eventColor,
                                    'excise' => $exciseColor,
                                ]);
                            } elseif ($eventCluster !== $exciseCluster) {
                                $vehicleViolations[] = ViolationType::COLOR_MISMATCHED;
                                $vehicleViolations[] = ViolationType::EXCISE;
                                Log::notice("Color mismatch detected (cluster)", [
                                    'event' => $eventColor,
                                    'event_cluster' => $eventCluster,
                                    'excise' => $exciseColor,
                                    'excise_cluster' => $exciseCluster,
                                ]);
                            } else {
                                $vehicleViolations[] = ViolationType::EXCISE;
                                Log::notice("Excise violation raised despite cluster match", [
                                    'event' => $eventColor,
                                    'excise' => $exciseColor,
                                    'cluster' => $eventCluster,
                                ]);
                            }


                        }

                        // Manufacturer mismatch (only if both exist)
                        $eventManufacture = $vehicleManufactureName ?? null;
                        $exciseManufacture = $vehicleInfo['manufacturerName'] ?? null;
                        if ($eventManufacture && $exciseManufacture && strcasecmp($eventManufacture, $exciseManufacture) !== 0) {
                            $vehicleViolations[] = ViolationType::VEHICLE_MANUFACTURE_MISMATCHED;
                            Log::notice("Manufacturer mismatch detected", [
                                'event' => $eventManufacture,
                                'excise' => $exciseManufacture,
                            ]);
                        }

                        // AVLC Crime check (only if AVLC data available)
                        if (!empty($avlcRecords)) {
                            $record = $avlcRecords[0];

                            $crime = strtoupper(trim($record['Crime'] ?? ''));
                            $statusRaw = trim((string) ($record['Status'] ?? ''));

                            // normalize for comparisons
                            $status = strtolower($statusRaw);

                            Log::info("Checking AVLC record", ['crime' => $crime, 'status' => $statusRaw]);

                            // if status explicitly shows vehicle recovered -> skip violation mapping
                            if ($status !== '' && strpos($status, 'recover') !== false) {
                                Log::notice("AVLC status indicates recovered — skipping violation mapping", ['status' => $statusRaw]);
                            } else {
                                // Only apply mapping if status is pending-like OR status is empty OR other cases (adjustable)
                                $isPendingLike = $status === '' ||
                                    strpos($status, 'pend') !== false ||
                                    strpos($status, 'open') !== false ||
                                    strpos($status, 'in progress') !== false;

                                if ($isPendingLike) {
                                    $crimeMapping = [
                                        'STOLEN' => ViolationType::STOLEN,
                                        'BURNT' => ViolationType::VEHICLE_BURNED,
                                        'SNATCHED' => ViolationType::VEHICLE_SNATCHED,
                                    ];

                                    if (isset($crimeMapping[$crime])) {
                                        $vehicleViolations[] = $crimeMapping[$crime];
                                        Log::notice("Crime violation detected", ['crime' => $crime, 'status' => $statusRaw]);
                                    } elseif (!empty($crime)) {
                                        $vehicleViolations[] = ViolationType::VEHICLE_WANTED;
                                        Log::notice("Unmapped crime, marking as WANTED", ['crime' => $crime, 'status' => $statusRaw]);
                                    } else {
                                        Log::info("No crime value to map", ['status' => $statusRaw]);
                                    }
                                } else {
                                    // Non-pending and non-recovered statuses — currently skipping mapping.
                                    Log::info("AVLC status not pending — skipping mapping", ['status' => $statusRaw]);
                                }
                            }
                        }


                        if (!empty($formattedPlateNo) && preg_match('/^(GS|GP|SP)/i', $formattedPlateNo)) {
                            $vehicleViolations[] = ViolationType::GOVERNMENT_ARMING;
                            Log::info("Violation Detected: Government vehicle detected", [
                                'plate' => $formattedPlateNo
                            ]);
                        }



                        // Fetch violation details if any
                        $violationDetails = [];
                        $violationNames = null;
                        if (!empty($vehicleViolations)) {
                            $violationDetails = DB::table('lookup_violation_types')
                                ->whereIn('id', $vehicleViolations)
                                ->get(['id', 'name', 'fines_amount', 'fines_act'])
                                ->toArray();

                            $violationNames = implode(',', array_column($violationDetails, 'name'));

                            Log::info("Violation details fetched", ['violations' => $violationDetails]);


                        }

                        // Final payload
                        $responsePayload = [
                            'vehicle_info' => $vehicleInfo,
                            'vehicle_violations' => $vehicleViolations,
                            'violation_details' => $violationNames,
                            'avlc_info' => $vehicleAvlcInfo,
                            'cplc_info' => $vehicleCplcInfo,
                        ];

                        Log::info("Final Vehicle Violations", $responsePayload);

                        if (!empty($vehicleViolations)) {
                            Log::warning("Violations Detected", [
                                'regNo' => $formattedPlateNo,
                                'violations' => $violationNames,
                            ]);
                        } else {
                            Log::info("No Violations Detected", ['regNo' => $formattedPlateNo]);
                        }

                    } catch (Exception $e) {
                        Log::error("Excise API call failed", [
                            'regNo' => $formattedPlateNo ?? $anprVehicleNumber ?? null,
                            'error' => $e->getMessage(),
                            'trace' => $e->getTraceAsString(),
                        ]);
                    }


                } else {
                    $componentId = HikAlertComponentType::CRIMINAL_ARMING_ALERT;
                    $alarmHumans = $attribute['alarmHumans'] ?? null;
                    Log::info("Using CRIMINAL_ARMING_ALERT directly");
                    Log::info("Alarm humans for CRIMINAL: " . json_encode($alarmHumans, JSON_PRETTY_PRINT));
                    Log::info("Component ID: " . $componentId);
                    foreach ($alarmHumans as $index => $human) {
                        $alarmHumans[$index]['similarity'] = $human['similarity'] * 100;
                    }
                    usort($alarmHumans, function ($a, $b) {
                        return $b['similarity'] <=> $a['similarity'];
                    });
                    $highestSimilarityHuman = $alarmHumans[0];
                    $highestSimilarityHuman['similarity'] = intval($highestSimilarityHuman['similarity']) . '%';
                    Log::info("Highest similarity human: " . json_encode($highestSimilarityHuman, JSON_PRETTY_PRINT));
                }
                // $transInfo = isset($firstEvent['transInfo']) ? json_decode($firstEvent['transInfo'], true) : [];
                /* function getTagValue($tags, $keyName)
                {
                    foreach ($tags as $tag) {
                        if ($tag['name'] === $keyName) {
                            return $tag['value'];
                        }
                    }
                    return null;
                } */

                // Prepare data for `cameraFeed` request
                if ($componentId === HikAlertComponentType::VEHICLE_ARMING_ALERT) {
                    if (!empty($vehicleViolations)) {
                        $violationsDetected = $vehicleViolations;
                    } else {
                        $violationsDetected = [ViolationType::VIOLATION_UNKNOWN];
                    }
                } else {
                    $violationsDetected = [ViolationType::CRO_ARMING];
                }
                Log::info("Violations detected: " . json_encode($violationsDetected, JSON_PRETTY_PRINT));
                try {
                    if ($componentId === HikAlertComponentType::VEHICLE_ARMING_ALERT) {
                        $vehicleManufactureKey = $transInfo['vehicleAlarmResult'][0]['target'][0]['vehicle']['vehicleColor']['value'] ?? null;
                        Log::info("vehicleManufactureKey");
                        Log::info($vehicleManufactureKey);
                        $isFromLocalStorage = env('IS_FROM_LOCALSTORAGE');
                        Log::info("isFromLocalStorage...env");
                        Log::info($isFromLocalStorage);
                        $isFromHikStorage = env('IS_FROM_HIKSTORAGE');
                        Log::info("isFromHikStorage...env");
                        Log::info($isFromHikStorage);

                        $snappedPicUrl = $firstEvent['snappedPicUrl'] ?? null;
                        $numPlatePicUrl = $transInfo['vehicleAlarmResult'][0]['targetAttrs']['platePicUrl'] ?? null;

                        // Prepare payload
                        $payload = [];

                        if ($isFromLocalStorage === 'true') {
                            $payload["anpr_snapped_photo_path"] = $snappedPicUrl ? '/' . (new HikVisionImageHelper())->downloadFullImagePathToLocal($snappedPicUrl, 'vehicle') : null;
                            Log::info("anpr_snapped_photo_path.....in first loop");
                            $payload["anpr_numplate_photo_path"] = $numPlatePicUrl ? '/' . (new HikVisionImageHelper())->downloadNumPlateImagePathToLocal($numPlatePicUrl, 'Num_Plate') : null;
                            $payload["anpr_snapped_photo_path_origin"] = $snappedPicUrl ?? null;
                            $payload["anpr_numplate_photo_path_origin"] = $numPlatePicUrl ?? null;
                        } elseif ($isFromHikStorage === 1 || $isFromHikStorage == true) {
                            $payload["anpr_snapped_photo_path"] = (new HikVisionImageHelper())->stripBaseUrl($snappedPicUrl);
                            Log::info("anpr_snapped_photo_path");
                            Log::info($payload["anpr_snapped_photo_path"]);
                            $payload["anpr_numplate_photo_path"] = (new HikVisionImageHelper())->stripBaseUrl($numPlatePicUrl);
                            Log::info("anpr_numplate_photo_path");
                            Log::info($payload["anpr_numplate_photo_path"]);
                            // unset($payload["anpr_snapped_photo_path_origin"], $payload["anpr_numplate_photo_path_origin"]);
                        } else {
                            $payload["anpr_snapped_photo_path"] = $snappedPicUrl;
                            $payload["anpr_numplate_photo_path"] = $numPlatePicUrl;
                            $payload["anpr_snapped_photo_path_origin"] = $snappedPicUrl;
                            $payload["anpr_numplate_photo_path_origin"] = $numPlatePicUrl;
                        }

                        Log::info("vehicleManufactureName");
                        $forwardData = [
                            // "feed_data" => $reqParams,
                            "component_id" => HikAlertComponentType::VEHICLE_ARMING_ALERT,
                            "is_from_localstorage" => $isFromLocalStorage,
                            "is_from_hikstorage" => $isFromHikStorage,
                            "alert_type_id" => AlertType::VECHILCE,
                            "violation_ids" => $violationsDetected ?? [ViolationType::VIOLATION_UNKNOWN],
                            "cad_event_receive_dt" => $timestamp,
                            "anpr_snapped_dt" => isset($firstEvent['happenTime']) ? Carbon::parse($firstEvent['happenTime'])->format('Y-m-d\TH:i:s') : now()->format('Y-m-d\TH:i:s'),
                            "anpr_vehicle_speed" => $transInfo['vehicleAlarmResult'][0]['targetAttrs']['vehicleSpeed'] ?? null,
                            "anpr_vehicle_numplate" => $transInfo['vehicleAlarmResult'][0]['target'][0]['vehicle']['plateNo']['value'] ?? null,
                            "anpr_vehicle_type" => $transInfo['vehicleAlarmResult'][0]['target'][0]['vehicle']['vehicleType']['value'] ?? null,
                            "anpr_vehicle_color" => $transInfo['vehicleAlarmResult'][0]['target'][0]['vehicle']['vehicleColor']['value'] ?? null,
                            "anpr_vehicle_manufacturer" => $vehicleManufactureName ?? null,
                            "anpr_vehicle_model" => $transInfo['vehicleAlarmResult'][0]['target'][0]['vehicle']['vehicleModel']['value'] ?? null,
                            "anpr_violation_details" => $violationNames,
                            "anpr_reference_location_id" => $firstEvent['srcName'] ?? null,
                            "anpr_reference_camera_id" => $transInfo['vehicleAlarmResult'][0]['targetAttrs']['cameraName'] ?? null,
                            // "anpr_snapped_photo_path" => isset($firstEvent['snappedPicUrl']) ? '/' . (new HikVisionImageHelper())->downloadFullImagePathToLocal($firstEvent['snappedPicUrl'], 'vehicle') : null,
                            "anpr_snapped_photo_path" => $payload["anpr_snapped_photo_path"] ?? null,
                            "anpr_snapped_photo_path_origin" => $firstEvent['snappedPicUrl'] ?? null,
                            // "anpr_numplate_photo_path" => isset($transInfo['vehicleAlarmResult'][0]['targetAttrs']['platePicUrl']) ? '/' . (new HikVisionImageHelper())->downloadNumPlateImagePathToLocal($transInfo['vehicleAlarmResult'][0]['targetAttrs']['platePicUrl'], 'Num_Plate') : null,
                            "anpr_numplate_photo_path" => $payload["anpr_numplate_photo_path"] ?? null,
                            "anpr_numplate_photo_path_origin" => $transInfo['vehicleAlarmResult'][0]['targetAttrs']['platePicUrl'] ?? null,
                            "ex_book_number" => $vehicleInfo['bookNumber'] ?? null,
                            "ex_registration_date" => $vehicleInfo['registrationDate'] ?? null,
                            "ex_latest_tax_paid" => $vehicleInfo['lastTaxPaid'] ?? null,
                            "ex_chassis_number" => $vehicleInfo['chassisNumber'] ?? null,
                            "ex_manufacturer_name" => $vehicleInfo['manufacturerName'] ?? null,
                            "ex_engine_number" => $vehicleInfo['engineNumber'] ?? null,
                            "ex_model_year" => $vehicleInfo['modelYear'] ?? null,
                            "ex_color" => $vehicleInfo['color'] ?? null,
                            "ex_anpr_vehicle_type" => $vehicleInfo['vehicleType'] ?? null,
                            "ex_owner_name" => $vehicleInfo['ownerName'] ?? null,
                            "ex_owner_address" => $vehicleInfo['ownerAddress'] ?? null,
                            "ex_owner_mobile_number" => $vehicleInfo['ownerMobileNumber'] ?? null,
                            "ex_owner_type" => $vehicleInfo['ownerType'] ?? null,
                            "ex_cplc_status" => $vehicleInfo['cplcStatus'] ?? null,
                            "avlc_crime" => $vehicleAvlcInfo['Crime'] ?? null,
                            "avlc_status" => $vehicleAvlcInfo['Status'] ?? null,
                            "avlc_fir_num" => $vehicleAvlcInfo['FirNo'] ?? null,
                            "avlc_fir_date" => $vehicleAvlcInfo['FirDate'] ?? null,
                            "avlc_police_station" => $vehicleAvlcInfo['PoliceStation'] ?? null,
                            "avlc_registration_num" => $vehicleAvlcInfo['RegNo'] ?? null,
                        ];
                    } else {
                        Log::info("Processing CRIMINAL_ARMING_ALERT: ");
                        Log::info($violationsDetected);
                        $forwardData = [
                            // "feed_data" => $reqParams,
                            "component_id" => HikAlertComponentType::CRIMINAL_ARMING_ALERT,
                            "alert_type_id" => AlertType::CRIMINAL,
                            "violation_ids" => $violationsDetected ?? [ViolationType::CRO_ARMING],
                            "cro_id" => $highestSimilarityHuman['certificateNumber'] ?? null,
                            "cro_criminal_name" => $attribute['humanName'] ?? null,
                            "cro_similarity" => $highestSimilarityHuman['similarity'] ?? null,
                            "cro_snapped_photo_path" => isset($attribute['facePicUrl']) ? '/' . (new HikVisionImageHelper())->downloadSnappedPicImagePathToLocalForCro($attribute['facePicUrl'], 'cro_snapped') : null,
                            "cro_snapped_photo_path_origin" => $attribute['facePicUrl'] ?? null,
                            "cro_reference_photo_path" => isset($highestSimilarityHuman['facePicUrl']) ? '/' . (new HikVisionImageHelper())->downloadReferencePicImagePathToLocalForCro($highestSimilarityHuman['facePicUrl'], 'cro_reference') : null,
                            "cro_reference_photo_path_origin" => $highestSimilarityHuman['facePicUrl'] ?? null,
                            "cro_age" => $attribute['age'] ?? null,
                            "cro_gender" => $attribute['gender'] ?? null,
                            "cro_details" => $firstEvent['remark'] ?? null,
                            "cad_event_receive_dt" => $timestamp,
                            "anpr_snapped_dt" => isset($firstEvent['happenTime']) ? Carbon::parse($firstEvent['happenTime'])->format('Y-m-d\TH:i:s') : now()->format('Y-m-d\TH:i:s'),
                            "anpr_violation_details" => "Criminal",
                            "anpr_reference_location_id" => $firstEvent['srcName'] ?? null,
                            "anpr_reference_camera_id" => $attribute['cameraName'] ?? null,
                            "anpr_snapped_photo_path" => isset($attribute['bkgPicUrl']) ? '/' . (new HikVisionImageHelper())->downloadCapturedCroFullPicPathToLocal($attribute['bkgPicUrl'], 'capturedCroFullPicUrl') : null,
                            "anpr_snapped_photo_path_origin" => $attribute['bkgPicUrl'] ?? null,
                            "anpr_numplate_photo_path" => null,
                        ];
                    }

                    Log::info('Forwarding data to cameraFeed endpoint', [
                        'componentId' => $componentId,
                        'payload' => $forwardData,
                    ]);

                    try {
                        $response = Http::post(url('/admin/violations/create'), $forwardData);

                        if ($response->failed()) {
                            Log::error('Failed to forward data to cameraFeed endpoint', [
                                'componentId' => $componentId,
                                'response' => $response->body(),
                            ]);
                            HikEventFeed::create([
                                'hik_feed' => json_encode($firstEvent),
                                'cad_request_body' => json_encode($forwardData),
                                'cad_response_body' => $response->body(),
                                'cad_response_code' => $response->status()
                            ]);
                            return response()->json([
                                'success' => false,
                                'message' => 'Failed to forward data to cameraFeed endpoint.',
                                'error' => $response->body()
                            ], 500);
                        }
                    } catch (\Throwable $e) {
                        Log::error('Exception during forward to cameraFeed endpoint', [
                            'componentId' => $componentId,
                            'error' => $e->getMessage(),
                        ]);

                        HikEventFeed::create([
                            'hik_feed' => json_encode($firstEvent),
                            'cad_request_body' => json_encode($forwardData),
                            'cad_response_body' => $e->getMessage(),
                            'cad_response_code' => $e->getCode()
                        ]);

                        return response()->json([
                            'success' => false,
                            'message' => 'Exception occurred while forwarding data.',
                            'error' => $e->getMessage()
                        ], 500);
                    }
                    // Log the successful forwarding
                    HikEventFeed::create([
                        'hik_feed' => json_encode($firstEvent),
                        'cad_request_body' => json_encode($forwardData),
                        'cad_response_body' => $response->body(),
                        'cad_response_code' => $response->status()
                    ]);
                    // Log the successful forwarding
                    Log::info('Forwarded data to /admin/violations/create', [
                        'hikFeed' => $firstEvent,
                        'componentId' => $componentId,
                        'payload' => $forwardData,
                        'status' => $response->status(),
                    ]);
                } catch (\Throwable $e) {
                    Log::error('Failed to forward data to cameraFeed endpoint', [
                        'componentId' => $componentId,
                        'error' => $e->getMessage(),
                    ]);

                    return response()->json([
                        'success' => false,
                        'message' => 'Failed to forward data to cameraFeed endpoint.',
                        'error' => $e->getMessage()
                    ], 500);
                }

                return response()->json([
                    'message' => 'Request transformed and forwarded successfully.',
                    'forwarded_data' => $forwardData,
                    'response_from_cameraFeed' => $response->json()
                ], 200);
            } catch (\Throwable $e) {
                Log::error("$logPrefix [EventId # $eventId, Plate no : [$plateNo], CameraName : $camera , Failed to process event.", [
                    'error' => $e->getMessage(),
                    'trace' => $e->getTraceAsString(),
                ]);
            }

            // Log any important details
            Log::info("[$logPrefix] Completed processing for plate: $plateNo");

        } catch (\Throwable $e) {
            Log::error("[$logPrefix] Error processing event", [
                'error' => $e->getMessage(),
                'event' => $this->event,
            ]);
        }
    }
}
