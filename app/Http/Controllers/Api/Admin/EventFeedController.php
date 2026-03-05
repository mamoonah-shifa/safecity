<?php

namespace App\Http\Controllers\Api\Admin;

use App\Enums\AlertType;
use App\Enums\ViolationType;
use App\Exceptions\MyBadRequstException;
use App\Helpers\CommonHelper;
use App\Helpers\HikVisionImageHelper;
use App\Helpers\WebSocketClientHelper;
use App\Http\Controllers\Api\BaseController;
use App\Models\Camera;
use App\Models\Location;
use App\Models\LookupCity;
use App\Models\LookupViolationType;
use App\Models\RptLocationSummeryDaily;
use App\Models\Vehicle;
use App\Observers\VehicleObserver;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\FacadesLog;
use Illuminate\Support\Str;
use Throwable;

class EventFeedController extends BaseController
{
    static $requestParamForCreate = [
        "alert_type_id",
        "location_lat",
        "location_long",
        "violation_ids",
        "extra_note",
        "anpr_snapped_dt",
        "anpr_reference_location_id",
        "anpr_reference_camera_id",
        "anpr_vehicle_speed",
        "anpr_vehicle_numplate",
        "anpr_vehicle_type",
        "anpr_vehicle_color",
        "anpr_vehicle_manufacturer",
        "anpr_vehicle_model",
        "anpr_violation_details",
        "anpr_snapped_photo_path",
        "anpr_snapped_photo_path_origin",
        "cro_snapped_photo_path_origin",
        "cro_reference_photo_path_origin",
        "anpr_numplate_photo_path",
        "anpr_numplate_photo_path_origin",
        "anpr_video_url",
        "ex_book_number",
        "ex_registration_date",
        "ex_latest_tax_paid",
        "ex_chassis_number",
        "ex_manufacturer_name",
        "ex_engine_number",
        "ex_model_year",
        "ex_color",
        "ex_anpr_vehicle_type",
        "ex_owner_name",
        "ex_owner_address",
        "ex_owner_mobile_number",
        "ex_owner_type",
        "ex_cplc_status",
        "cro_id",
        "cro_criminal_name",
        "cro_similarity",
        "cro_snapped_photo_path",
        "cro_reference_photo_path",
        "cro_age",
        "cro_gender",
        "cro_details",
        "avlc_crime",
        "avlc_status",
        "avlc_fir_num",
        "avlc_fir_date",
        "avlc_police_station",
        "avlc_registration_num",
        "camera_index_code",
        "cad_event_receive_dt"
    ];
    static $requestParamForUpdate = [];
    static $validationMessagesForCreate = [
        'anpr_snapped_dt.required' => 'anpr_snapped_dt is required.',
        'anpr_violation_details.required' => 'anpr_violation_details is required.',
        'anpr_reference_location_id.required' => 'anpr_reference_location_id is required.',
    ];
    protected $request;
    public function __construct(Request $request)
    {
        $this->request = $request;
        parent::__construct(Vehicle::class);
    }
    static $validationMessagesForUpdate = [
        'latest_action_id.required' => 'action_id is required.',
    ];
    public function getValidationRulesForCreate(&$reqParams)
    {
        return [
            'anpr_snapped_dt' => 'required',
            'anpr_violation_details' => 'required',
            'anpr_reference_location_id' => 'required'
        ];
    }
    public function getValidationRulesForUpdate(&$reqParams)
    {
        return [
            'latest_action_id' => 'required',
        ];
    }
    public function cameraFeed()
    {
        Log::info('CameraFeed() initiated', ['payload' => $this->request->all()]);
        $cadCameraFeedAlertReceivingTimestamp = now()->format('Y-m-d H:i:s');
        try {
            $incoming = $this->request->all();
            // If payload exists, unwrap it:
            if (isset($incoming['payload']) && is_array($incoming['payload'])) {
                $incoming = $incoming['payload'];
            }
            Log::info('Final incoming unpacked data', $incoming);
            // Extract request fields
            $request = Arr::only($this->request->all(), $this->getRequestParamForCreate());
            $data = $request;
            $data['camera_feed'] = $this->request->all();
            Log::debug('Parsed initial request params', ['parsed_request' => $request]);
            // parse alert type
            if (!array_key_exists('alert_type_id', $request)) {
                Log::warning('alert_type_id missing from request');
                throw new MyBadRequstException("alert_type_id is missing.");
            }
            $data['alert_type_id'] = $request['alert_type_id'];
            // parse location
            if (!array_key_exists('anpr_reference_location_id', $request)) {
                Log::warning('anpr_reference_location_id missing');
                throw new MyBadRequstException("anpr_reference_location_id is empty.");
            }
            Log::debug('Searching location by reference_location_id', [
                'reference_location_id' => $request['anpr_reference_location_id']
            ]);
            $location = Location::where('reference_location_id', $request['anpr_reference_location_id'])->first();
            if (!$location) {
                Log::error('Location not found in DB', [
                    'reference_location_id' => $request['anpr_reference_location_id']
                ]);
                throw new MyBadRequstException("anpr_reference_location_id not configured in locations table.");
            }
            Log::info('Location matched', ['location_id' => $location->id]);
            
            $data['location_id'] = $location->id;
            $data['location_id_name'] = $location->name;
            $data['reference_location_id'] = $location->reference_location_id;
            $data['location_lat'] = $location->latitude;
            $data['location_long'] = $location->longitude;
            $data['cad_event_receive_dt'] = $cadCameraFeedAlertReceivingTimestamp;
            Log::info('CAD event receive timestamp set', [
                'cad_event_receive_dt' => $data['cad_event_receive_dt']
            ]);
            /* Log::info("is_from_localstorage");
            Log::info($data['is_from_localstorage']);
            // $data['is_from_localstorage'] = $request['is_from_localstorage'] ?? false;
            Log::info($request['is_from_localstorage']);
            Log::info("is_from_hikstorage");
            // $data['is_from_hikstorage'] = $request['is_from_hikstorage'] ?? false;
            Log::info($request['is_from_hikstorage']); */
            $payload = $this->request->payload ?? $this->request->all();
            $reqParams = $this->request->all();
            $data['is_from_localstorage'] = $payload['is_from_localstorage'] ?? false;
            $data['is_from_hikstorage'] = $payload['is_from_hikstorage'] ?? false;
            Log::info("is_from_localstorage", [$data['is_from_localstorage']]);
            Log::info("is_from_hikstorage", [$data['is_from_hikstorage']]);
            // parse camera
            if (!array_key_exists('anpr_reference_camera_id', $request)) {
                Log::warning('anpr_reference_camera_id missing');
                throw new MyBadRequstException("anpr_reference_camera_id is empty.");
            }
            Log::debug('Searching camera by reference_camera_id', [
                'reference_camera_id' => $request['anpr_reference_camera_id']
            ]);
            $camera = Camera::where('reference_camera_id', $request['anpr_reference_camera_id'])->first();
            if (!$camera) {
                Log::error('Camera not found in DB', [
                    'reference_camera_id' => $request['anpr_reference_camera_id']
                ]);
                throw new MyBadRequstException("anpr_reference_camera_id not configured in camera table.");
            }
            Log::info('Camera matched', ['camera_id' => $camera->id]);
            $data['camera_id'] = $camera->id;
            $data['camera_id_name'] = $camera->name;
            $data['reference_camera_id'] = $camera->reference_camera_id;
            // parse violations
            if (!array_key_exists('violation_ids', $request) || !is_array($request['violation_ids'])) {
                Log::warning('violation_ids missing or invalid');
                throw new MyBadRequstException("violation_ids is empty or not an array of ids.");
            }
            Log::debug('Fetching violation types', [
                'violation_ids' => $request['violation_ids']
            ]);
            $lookupViolationTypes = LookupViolationType::select('id', 'name', 'violation_category_id', 'violation_category_id_name', 'color_code')
                ->whereIn('id', $request['violation_ids'])
                ->get();
            if ($lookupViolationTypes->isEmpty()) {
                Log::error('Violation IDs not found in lookup table');
                throw new MyBadRequstException("violation_ids have not found in lookup violation type table.");
            }
            Log::info('Violation types loaded', [
                'count' => $lookupViolationTypes->count()
            ]);
            $data['violation_ids'] = $lookupViolationTypes->pluck('id')->toArray();
            // applying logic that if any violation or vehicle is found in cad_armed table, then mark the alert type as 'Cad Arming'
            $data['anpr_vehicle_numplate'] = Str::upper(trim($data['anpr_vehicle_numplate'] ?? ''));
            $numberPlate = $data['anpr_vehicle_numplate'];
            Log::info('Checking for matching armed record for vehicle num plate', ['num_plate' => $data['anpr_vehicle_numplate']]);
            if (!empty($numberPlate)) {
                $armedRecord = \App\Models\CadArming::where('num_plate', $numberPlate)
                    ->where('status', \App\Enums\CadArmingStatus::ARMED)
                    ->first();
                Log::info('Armed Record found: ', [$armedRecord]);
                if ($armedRecord) {
                    Log::info('Matching armed record found, adding CAD Arming violations', [
                        'num_plate' => $numberPlate,
                        'violation_category_id' => $armedRecord->violation_category_id,
                    ]);
                    $cadArmingViolationId = ViolationType::CAD_ARMING;
                    $data['violation_ids'] = array_unique(array_merge(
                        $data['violation_ids'],
                        [
                            $armedRecord->violation_category_id,
                            $cadArmingViolationId
                        ]
                    ));
                }
            }
            $data['violation_ids_name'] = $lookupViolationTypes->toArray();
            // mark high alert
            $data['high_alert'] = VehicleObserver::parseHighAlert($data['violation_ids']);
            Log::info('High alert parsed', [
                'high_alert' => $data['high_alert']
            ]);
            $storageUrl = [];
            $storageUrl['is_from_localstorage'] = $data['is_from_localstorage'];
            $storageUrl['is_from_hikstorage'] = $data['is_from_hikstorage'];
            $cameraIndexCode = $request['camera_index_code'] ?? null;
            if ($cameraIndexCode) {
                Log::info('Camera index code found in request', [
                    'camera_index_code' => $cameraIndexCode
                ]);
            }
            Log::info('Fetching or creating camera for camera_index_code', [
                'camera_index_code' => $cameraIndexCode
            ]);
            Log::info($data);
            // create main model
            $model = $this->modelClass::create($data);
            Log::info('Violation created successfully', [
                'violation_id' => $model->id
            ]);
            // copy violations in pivot table 
            $model->violations()->sync($data['violation_ids']);
            Log::debug('Pivot table synced for violation', [
                'violation_id' => $model->id,
                'violation_ids' => $data['violation_ids']
            ]);
            Log::info("RptLocationSummeryDaily::where('location_id')
                ->where('date', Carbon::today()->format('Y-m-d'))
                ->first();");
            Log::info(RptLocationSummeryDaily::where('location_id', $model->location_id)
                ->where('date', Carbon::today()->format('Y-m-d'))
                ->first());
            // update reporting & notify
            Log::info('Updating reporting for violation', ['violation_id' => $model->id]);
            Log::info('Violation IDs for reporting update', ['violation_ids' => $data['violation_ids']]);
            // VehicleObserver::updateReporting($model, $data['violation_ids']);
            Log::info('Sending WebSocket notifications');
            Log::info('Notifying clients about new violation', [
                'violation_id' => $model->id
            ]);
            Log::info('notifyClients() called');
            $this->notifyClients($model, $location, $storageUrl, $cameraIndexCode);
            Log::info('CameraFeed() completed successfully');
            return $this->sendOk(['data' => $model]);
        } catch (MyBadRequstException $e) {
            Log::warning('Bad request in CameraFeed()', [
                'message' => $e->getMessage(),
                'payload' => $this->request->all()
            ]);
            return $this->sendBadRequest([
                'request_body_issue' => $e->getMessage(),
                'request_body' => $request ?? []
            ]);
        } catch (Throwable $e) {
            Log::error('CameraFeed() processing failed', [
                'error_message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'payload' => $this->request->all()
            ]);
            return $this->sendInternalServerError($e);
        }
    }


    public function saveRemoteImage(Request $request)
    {
        $validated = $request->validate([
            'url'    => 'required|url',
            'prefix' => 'nullable|string|max:50',
            'type'   => 'required|in:vehicle,cro_full,cro_snapped,cro_reference,num_plate',
        ]);

        $helper = new HikVisionImageHelper();

        $methodMap = [
            'vehicle'       => 'downloadFullImagePathToLocal',
            'num_plate'     => 'downloadNumPlateImagePathToLocal',
            'cro_full'      => 'downloadCapturedCroFullPicPathToLocal',
            'cro_snapped'   => 'downloadSnappedPicImagePathToLocalForCro',
            'cro_reference' => 'downloadReferencePicImagePathToLocalForCro',
        ];

        $method = $methodMap[$validated['type']] ?? null;

        if (!$method) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid image type'
            ], 422);
        }

        try {
            $savedPath = $helper->$method(
                $validated['url'],
                $validated['prefix'] ?? $validated['type']
            );

            if ($savedPath === null) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to download or save image'
                ], 500);
            }

            $fullUrl = Storage::disk('public')->url($savedPath);

            return response()->json([
                'success'     => true,
                'path'        => $savedPath,
                'url'         => $fullUrl,
                'relative_url' => '/' . ltrim($savedPath, '/'),
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to save remote image in controller', [
                'url'   => $validated['url'],
                'type'  => $validated['type'],
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Server error while processing image'
            ], 500);
        }
    }

    private function notifyClients($violation, Location $location, $storageUrl, $cameraIndexCode): void
    {
        Log::debug('Preparing payload for WebSocket notification', [
            'violation_id' => $violation->id
        ]);
        $payload = [
            'auto_show_detail' => false,
            'camera_index_code' => $cameraIndexCode,
            'is_from_localstorage' => $storageUrl['is_from_localstorage'],
            'is_from_hikstorage' => $storageUrl['is_from_hikstorage'],
            'forward_location_ids_name' => $location->forward_location_ids_name,
            'rpt_location_summery_daily' => RptLocationSummeryDaily::where('location_id', $violation->location_id)
                ->where('date', Carbon::today()->format('Y-m-d'))
                ->first(),
            'missed_location_ids' => null,
            'violation' => $violation
        ];
        WebSocketClientHelper::notifyAlert($payload);
        Log::info('Clients notified successfully', [
            'violation_id' => $violation->id
        ]);
    }
    private function getOrCreateCamera(string $referenceCameraId, Location $location): Camera
    {
        Log::debug('Fetching or creating camera', ['reference_camera_id' => $referenceCameraId]);
        $camera = Camera::where('reference_camera_id', $referenceCameraId)->first();
        if ($camera) {
            Log::info('Existing camera found', ['camera_id' => $camera->id]);
            return $camera;
        }
        $city = LookupCity::find($location->city_id);
        $newCamera = Camera::create([
            'reference_camera_id' => $referenceCameraId,
            'name' => $referenceCameraId,
            'location_id' => $location->id,
            'location_id_name' => $location->name,
            'state_id' => $city->state_id ?? null,
            'state_id_name' => $city->state_id_name ?? null,
            'district_id' => $city->district_id ?? null,
            'district_id_name' => $city->district_id_name ?? null,
            'city_id' => $city->id ?? null,
            'city_id_name' => $city->name ?? null,
            'area_id' => $location->area_id ?? null,
            'area_id_name' => $location->area_id_name ?? null,
            'status' => 'active',
        ]);
        Log::info('New camera created', ['camera_id' => $newCamera->id]);
        return $newCamera;
    }
}
