<?php

namespace App\Http\Controllers\Api\Admin;

use App\Exports\VehiclesExport;
use App\Models\LookupViolationAction;
use App\Helpers\CommonHelper;
use App\Helpers\WebSocketClientHelper;
use App\Http\Controllers\Api\BaseController;
use App\Models\Location;
use App\Models\LookupViolationType;
use App\Models\RptAllLocationSummeryDaily;
use App\Models\RptLocationSummeryDaily;
use App\Models\Vehicle;
use App\Models\User;
use App\Models\UserViolationNotification;
use App\Models\VehicleActionMedia;
use App\Models\VehicleViolationAction;
use App\Observers\VehicleObserver;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Arr;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Exceptions\LaravelExcelException;
use Throwable;
use App\Models\ViolationChallan;
use Exception;
use Illuminate\Support\Facades\Auth;
use Validator;
use ZipArchive;

class VehicleController extends BaseController
{
    static $requestParamForCreate = [
        'alert_type_id',
        'anpr_snapped_dt',
        'high_alert',
        'anpr_vehicle_speed',
        'anpr_vehicle_numplate',
        'anpr_vehicle_type',
        'anpr_vehicle_color',
        'anpr_vehicle_manufacturer',
        'anpr_vehicle_model',
        'violation_seat_belt',
        'violation_mobile_use',
        'violations',
        'violation_details',
        'violations_count',
        'location_id',
        'location_id_name',
        'camera_id',
        'camera_id_name',
        'reference_location_id',
        'reference_camera_id',
        'full_image_path',
        'num_plate_image_path',
        'anpr_video_url',
        'camera_feed',
        'cro_feed',
        'action_id',
        'action_id_name',
        'action_remarks',
        'last_action_medias',
        'missed_location_ids',
        'action_user_id',
        'action_user_id_name',
        'action_dt',
        'action_user_id',
        'ack_user_id_name',
        'ack_dt',
        'latest_reviewed_by_user_id',
        'latest_reviewed_by_user_id_name',
        'reviewed_datetime',
        'is_reviewed',
        'forward_location_ids',
        'licence_plate_number',
        'capture_time',
        'capture_device',
        'arming_type',
        'arming_name',
        'arming_target',
        'arming_reason',
        'note',
        'details',
        'anpr_reference_location_id',
        'anpr_reference_camera_id',
        'anpr_vehicle_speed',
        'anpr_vehicle_numplate',
        'anpr_vehicle_type',
        'anpr_vehicle_color',
        'anpr_violation_seat_belt',
        'anpr_violation_mobile_use',
        'anpr_vehicle_manufacturer',
        'anpr_violation_details',
        'anpr_snapped_path',
        'anpr_numplate_photo_path',
        'ex_book_number',
        'ex_registration_date',
        'ex_last_tax_paid',
        'ex_chassis_number',
        'ex_manufacturer_name',
        'ex_engine_number',
        'ex_model_year',
        'ex_color',
        'ex_anpr_vehicle_type',
        'ex_owner_name',
        'ex_owner_address',
        'ex_owner_mobile_number',
        'ex_owner_type',
        'ex_cplc_status',
        'challan_status',
        'lane'
    ];
    static $requestParamForUpdate = [
        'action_id',
    ];
    static $validationMessagesForCreate = [
        'anpr_snapped_dt.required' => 'anpr_snapped_dt is required.',
        'violation_details.required' => 'violation_details is required.',
        'reference_location_id.required' => 'reference_location_id is required.',
    ];
    protected $request;
    public function __construct(Request $request)
    {
        $this->request = $request;
        parent::__construct(Vehicle::class);
    }
    static $validationMessagesForUpdate = [
        'action_id.required' => 'action_id is required.',
    ];
    public function getValidationRulesForCreate(&$reqParams)
    {
        return [];
    }
    public function getValidationRulesForUpdate(&$reqParams)
    {
        return ['action_id' => 'required'];
    }
    public function applyFindFilterBeforeReturn(&$reqParams, &$id, &$model)
    {
        $query = ViolationChallan::where('vehicle_id', $id);
        $firstChallan = (clone $query)->orderBy('issue_date', 'asc')->first();
        $defaultFrom = $firstChallan ? $firstChallan->issue_date->format('Y-m-d') : now()->format('Y-m-d');
        $defaultTo = now()->format('Y-m-d');
        $from = request('from_date', $defaultFrom);
        $to = request('to_date', $defaultTo);
        $challans = $query
            ->whereDate('issue_date', '>=', $from)
            ->whereDate('issue_date', '<=', $to)
            ->orderBy('issue_date', 'asc')
            ->get();
        // Agar record mila to assign karo model me
        if ($challans->isNotEmpty()) {
            $model->challans = $challans;
        } else {
            $model->challans = [['message' => 'No record found']];
        }
        return $model;
    }

    public function list(Request $request)
    {
        try {
            $page = 1;
            $page_size = 10;
            $filters = [];
            $select = ['*'];
            $sort_by = [['field' => 'id', 'order' => 'desc']];

            extract(CommonHelper::filterEmptyValues($request->all()));

            if ($page_size < 0 || $page_size > BaseController::$MAX_PAGE_SIZE) {
                $page_size = BaseController::$MAX_PAGE_SIZE;
            }

            // Base query
            $query = $this->modelClass::query();
            $this->applyListFilter($query, $filters);

            $response = $this->buildQueryResponse(
                $query,
                $request,
                $select,
                $page,
                $page_size,
                $sort_by
            );


            $allViolationIds = collect($response['data'])
                ->pluck('violation_ids')
                ->filter()
                ->flatMap(function ($ids) {
                    return is_array($ids) ? $ids : json_decode($ids, true);
                })
                ->unique()
                ->values()
                ->all();

            $violationsLookup = [];

            if (!empty($allViolationIds)) {
                $violationsLookup = LookupViolationType::with('category')
                    ->whereIn('id', $allViolationIds)
                    ->get()
                    ->keyBy('id');
            }

            $response['data'] = collect($response['data'])->map(function ($item) use ($violationsLookup) {
                if (!empty($item['violation_ids'])) {
                    $violationIds = is_array($item['violation_ids'])
                        ? $item['violation_ids']
                        : json_decode($item['violation_ids'], true);

                    $item['violation_ids_name'] = collect($violationIds)
                        ->map(function ($id) use ($violationsLookup) {

                            if (!isset($violationsLookup[$id])) {
                                return null;
                            }

                            $violation = $violationsLookup[$id];

                            return [
                                'id' => $violation->id,
                                'name' => $violation->name,
                                'violation_category_id' => $violation->violation_category_id,
                                'violation_category_id_name' => $violation->violation_category_id_name,
                                'color_code' => $violation->color_code,
                                'category' => $violation->category
                            ];
                        })
                        ->filter()
                        ->values()
                        ->all();
                } else {
                    $item['violation_ids_name'] = [];
                }

                return $item;
            })->values()->all();
        } catch (Throwable $e) {
            Log::error('[VEHICLE_LIST] API failed', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString()
            ]);

            return $this->sendInternalServerError($e);
        }

        return $this->sendOk($response);
    }



    /**
     * return object
     *
     * @return \Illuminate\Http\Response
     */
    public function find(Request $request, $id)
    {
        try {
            $model = $this->modelClass::find($id);

            if (!$model) {
                return $this->sendBadRequest(['id' => 'Record do not exist']);
            }

            $model = $this->applyFindFilterBeforeReturn($request, $id, $model);

            $model->action = $model->actions()
                ->with('action')
                ->orderBy('action_dt', 'desc')
                ->get()
                ->map(function ($row) {

                    $medias = VehicleActionMedia::where('violation_id', $row->id)->get();

                    return [
                        'latest_action_id' => $row->action->id ?? null,
                        'latest_action_id_name' => $row->action->name ?? null,
                        'latest_action_remarks' => $row->remarks ?? null,
                        'latest_action_medias' => $medias,
                        'latest_action_user_id' => $row->user_id ?? null,
                        'latest_action_user_id_name' => $row->user_name ?? null,
                        'latest_action_dt' => $row->action_dt ?? $row->created_at,
                        'missed_location_ids' => $row->missed_location_ids ?? [],
                    ];
                });


            return $this->sendOk([
                self::getModelClassSnakeCase($model) => $model
            ]);
        } catch (Throwable $e) {
            Log::error($e);
            return $this->sendInternalServerError($e);
        }
    }

    public function checkForUpdate(Request $request)
    {
        try {
            $clientVersion = $request->input('version_number');
            if (empty($clientVersion)) {
                return response()->json([
                    'update_required' => false,
                    'message' => 'No version number provided.',
                ], 400);
            }
            try {
                $latestVersion = DB::table('app_setting')
                    ->where('key', 'version_number')
                    ->where('status', 'Updated')
                    ->value('value');
                Log::info("Latest Version from DB: " . ($latestVersion ?? 'Not Found'));
                if (empty($latestVersion)) {
                    return response()->json([
                        'update_required' => false,
                        'message' => 'No updated version found in the database.',
                    ], 404);
                }
            } catch (\Exception $e) {
                Log::error("Database Error: " . $e->getMessage());
                return response()->json([
                    'update_required' => false,
                    'message' => 'Failed to fetch version from the database.',
                    'error' => $e->getMessage(),
                ], 500);
            }
            Log::info("Client Version: " . $clientVersion);
            if ($clientVersion !== $latestVersion) {
                $apkPath = '/app-release.apk';
                $apkUrl = url($apkPath);
                return response()->json([
                    'update_required' => true,
                    'version_number' => $latestVersion,
                    'apk_url' => $apkUrl,
                    'message' => 'A new version is available. Please update your app.',
                ]);
            }
            // No update required
            return response()->json([
                'update_required' => false,
                'message' => 'Your app is up to date.',
            ]);
        } catch (\Exception $e) {
            Log::error("Unexpected Error: " . $e->getMessage());
            return response()->json([
                'update_required' => false,
                'message' => 'An unexpected error occurred. Please try again later.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
    public function reportDownload(Request $request)
    {
        ini_set('memory_limit', '12G');
        // set_time_limit(800);
        set_time_limit(0);
        ini_set('max_execution_time', 0);

        Log::info('reportDownload started', [
            'memory_limit' => ini_get('memory_limit'),
            'max_execution_time' => ini_set('max_execution_time', 0),
            'request_input' => $request->all()
        ]);
        try {
            $baseStorageUrl = env('STORAGE_URL');
            Log::debug('Base storage URL set', ['url' => $baseStorageUrl]);

            $filters = CommonHelper::filterEmptyValues($request->input('filters', []));
            Log::debug('Filters processed', ['filters' => $filters]);

            $sort_by = $request->input('sort_by', [['field' => 'id', 'order' => 'asc']]);

            // $per_page = $request->input('per_page', 500);
            Log::debug('Request parameters parsed', [
                // 'per_page' => $per_page,
                'sort_by' => $sort_by
            ]);

            $select = [
                DB::raw("CASE WHEN violations.alert_type_id = 1 THEN 'Vehicle' ELSE 'Criminal' END as alert_type_id"),
                DB::raw("CASE WHEN violations.high_alert = 1 THEN 'High Alert' ELSE 'Minor Alert' END as high_alert"),
                'location_id',
                'location_id_name',
                'location_lat',
                'location_long',
                'camera_id',
                'camera_id_name',
                'extra_note',
                'anpr_snapped_dt',
                'anpr_reference_location_id',
                'anpr_reference_camera_id',
                'anpr_vehicle_speed',
                'anpr_vehicle_numplate',
                'anpr_vehicle_type',
                'anpr_vehicle_color',
                'anpr_vehicle_manufacturer',
                'anpr_vehicle_model',
                'anpr_violation_details',
                DB::raw("CONCAT('$baseStorageUrl', IFNULL(violations.anpr_snapped_photo_path, '')) as anpr_snapped_photo_path"),
                DB::raw("CONCAT('$baseStorageUrl', IFNULL(violations.anpr_numplate_photo_path, '')) as anpr_numplate_photo_path"),
                DB::raw("CONCAT('$baseStorageUrl', IFNULL(violations.anpr_video_url, '')) as anpr_video_url"),
                'anpr_camera_1_lat',
                'anpr_camera_1_long',
                'anpr_camera_2_lat',
                'anpr_camera_2_long',
                'anpr_camera_3_lat',
                'anpr_camera_3_long',
                'anpr_vehicle_1_lat',
                'anpr_vehicle_1_long',
                'anpr_vehicle_2_lat',
                'anpr_vehicle_2_long',
                'anpr_vehicle_3_lat',
                'anpr_vehicle_3_long',
                'ex_book_number',
                'ex_registration_date',
                'ex_latest_tax_paid',
                'ex_chassis_number',
                'ex_manufacturer_name',
                'ex_engine_number',
                'ex_model_year',
                'ex_color',
                'ex_anpr_vehicle_type',
                'ex_owner_name',
                'ex_owner_address',
                'ex_owner_mobile_number',
                'ex_owner_type',
                'ex_cplc_status',
                'cro_id',
                'cro_criminal_name',
                'cro_similarity',
                DB::raw("CONCAT('$baseStorageUrl', IFNULL(violations.cro_snapped_photo_path, '')) as cro_snapped_photo_path"),
                DB::raw("CONCAT('$baseStorageUrl', IFNULL(violations.cro_reference_photo_path, '')) as cro_reference_photo_path"),
                'cro_age',
                'cro_gender',
                'cro_details',
                'violation_ids',
                DB::raw("
CASE 
    WHEN JSON_VALID(violations.violation_ids_name) 
    THEN JSON_UNQUOTE(JSON_EXTRACT(violations.violation_ids_name, '$[0].name'))
    ELSE NULL
END as violation_name
"),
                'violations_count',
                'latest_action_id',
                'latest_action_id_name',
                'latest_action_remarks',
                'latest_action_medias',
                'latest_action_user_id',
                'latest_action_user_id_name',
                'latest_action_dt',
                'latest_ack_user_id',
                'latest_ack_user_id_name',
                'latest_ack_dt',
                'latest_reviewed_by_user_id',
                'latest_reviewed_by_user_id_name',
                'latest_reviewed_datetime',
                DB::raw("CASE WHEN violations.is_reviewed = 1 THEN 'Yes' ELSE 'No' END as is_reviewed"),
                'vehicle_action_count',
                'vehicle_ack_count',
                'vehicle_missed_count',
                DB::raw("CASE WHEN JSON_LENGTH(missed_location_ids) > 0 THEN 'Yes' ELSE 'No' END as missed_location_ids"),
                DB::raw("CASE WHEN JSON_LENGTH(forward_location_ids) > 0 THEN 'Yes' ELSE 'No' END as forward_location_ids"),
                'feed_data',
                'created_at',
                'updated_at',
                'avlc_crime',
                'avlc_status',
                'avlc_fir_num',
                'avlc_fir_date',
                'avlc_police_station',
                'avlc_registration_num'
            ];

            // $per_page = $per_page > 100 ? 100 : $per_page;
            // Log::debug('Per page limit applied', ['per_page' => $per_page]);
            // $filters = $request->input('filters', []);
            // $filters = CommonHelper::filterEmptyValues($filters);
            // Log::debug('Filters processed', ['filters' => $filters]);
            $query = Vehicle::select($select);
            Log::debug('Query initialized with select statements');

            if (!empty($filters)) {
                if (!empty($filters['anpr_snapped_dt_from']) && !empty($filters['anpr_snapped_dt_to'])) {

                    // $query->whereBetween('anpr_snapped_dt', [$filters['anpr_snapped_dt_from'], $filters['anpr_snapped_dt_to']]);
                    $from = $filters['anpr_snapped_dt_from'] . ' 00:00:00';
                    $to = $filters['anpr_snapped_dt_to'] . ' 23:59:59';

                    $query->whereBetween('anpr_snapped_dt', [$from, $to]);
                    Log::debug('Applied datetime range filter', ['from' => $filters['anpr_snapped_dt_from'], 'to' => $filters['anpr_snapped_dt_to']]);
                } else if (!empty($filters['anpr_snapped_dt_from'])) {
                    $query->where('anpr_snapped_dt', '>=', $filters['anpr_snapped_dt_from']);
                    Log::debug('Applied datetime from filter', ['from' => $filters['anpr_snapped_dt_from']]);
                }
                if (!empty($filters['anpr_vehicle_numplate'])) {
                    $query->where('anpr_vehicle_numplate', $filters['anpr_vehicle_numplate']);
                    Log::debug('Applied anpr_vehicle_numplate filter', ['anpr_vehicle_numplate' => $filters['anpr_vehicle_numplate']]);
                }
                if (!empty($filters['is_reviewed'])) {
                    $query->where('is_reviewed', $filters['is_reviewed']);
                    Log::debug('Applied is_reviewed filter', ['is_reviewed' => $filters['is_reviewed']]);
                }
                if (!empty($filters['anpr_vehicle_model'])) {
                    $query->where('anpr_vehicle_model', 'LIKE', '%' . $filters['anpr_vehicle_model'] . '%');
                    Log::debug('Applied anpr_vehicle_model filter', ['anpr_vehicle_model' => $filters['anpr_vehicle_model']]);
                }
                if (!empty($filters['anpr_vehicle_type'])) {
                    $query->where('anpr_vehicle_type', 'LIKE', '%' . $filters['anpr_vehicle_type'] . '%');
                    Log::debug('Applied anpr_vehicle_type filter', ['anpr_vehicle_type' => $filters['anpr_vehicle_type']]);
                }
                if (!empty($filters['anpr_vehicle_manufacturer'])) {
                    $query->where('anpr_vehicle_manufacturer', 'LIKE', '%' . $filters['anpr_vehicle_manufacturer'] . '%');
                    Log::debug('Applied anpr_vehicle_manufacturer filter', ['anpr_vehicle_manufacturer' => $filters['anpr_vehicle_manufacturer']]);
                }
                if (!empty($filters['location_id'])) {
                    $query->whereIn('location_id', $filters['location_id']);
                    Log::debug('Applied location_id filter', ['location_id' => $filters['location_id']]);
                }
                if (!empty($filters['alert_type_id'])) {
                    $query->where('alert_type_id', $filters['alert_type_id']);
                    Log::debug('Applied alert_type_id filter', ['alert_type_id' => $filters['alert_type_id']]);
                }
                if (!empty($filters['action_id'])) {
                    $actionIds = $filters['action_id'];
                    if (is_array($actionIds) && count($actionIds) > 0) {
                        $query->whereIn('latest_action_id', $actionIds);
                        Log::debug('Applied action_id filter', ['action_ids' => $actionIds]);
                    }
                }
                if (!empty($filters['violation_type_ids'])) {
                    $violationTypeIds = array_map('intval', $filters['violation_type_ids']);

                    $query->whereExists(function ($q) use ($violationTypeIds) {
                        $q->select(DB::raw(1))
                            ->from('vehicle_violation as vv')
                            ->whereColumn('vv.violation_id', 'violations.id')
                            ->whereIn('vv.violation_type_id', $violationTypeIds);
                    });

                    Log::debug('Applied optimized violation_type_ids filter (EXISTS)', [
                        'violation_type_ids' => $violationTypeIds
                    ]);
                }
                if (!empty($filters['is_forwarded'])) {
                    if ($filters['is_forwarded'] == 1) {
                        $query->whereRaw('JSON_LENGTH(missed_location_ids) > 0');
                        Log::debug('Applied is_forwarded filter: Yes');
                    } else {
                        $query->whereRaw('(JSON_LENGTH(missed_location_ids) = 0 OR missed_location_ids IS NULL)');
                        Log::debug('Applied is_forwarded filter: No');
                    }
                }
            }
            // foreach ($sort_by as $sort) {
            //     $query->orderBy($sort['field'], $sort['order']);
            //     Log::debug('Applied sorting', ['field' => $sort['field'], 'order' => $sort['order']]);
            // }
            foreach ($sort_by as $sort) {
                if (isset($sort['field'], $sort['order']) && in_array($sort['order'], ['asc', 'desc'])) {
                    $query->orderBy($sort['field'], $sort['order']);
                    Log::debug('Applied sorting', ['field' => $sort['field'], 'order' => $sort['order']]);
                } else {
                    Log::warning('Invalid sort_by parameter ignored', ['sort' => $sort]);
                }
            }
            Log::debug('Query fully built, preparing for export');

            $documentType = $request->input('document_type', 'csv');
            Log::debug('Generating document', ['document_type' => $documentType]);
            if ($documentType == 'pdf') {
                $dataCollection = collect();
                $startTime = microtime(true);
                $chunkCount = 0;
                Log::debug('Starting data collection with chunking for PDF');
                $query->chunk(1000, function ($vehicles) use ($dataCollection, &$chunkCount) {
                    $chunkCount++;
                    foreach ($vehicles as $vehicle) {
                        $dataCollection->push($vehicle);
                    }
                    Log::debug('Processed chunk for PDF', [
                        'chunk_number' => $chunkCount,
                        'records_in_chunk' => count($vehicles),
                        'total_records_so_far' => $dataCollection->count()
                    ]);
                });
                $endTime = microtime(true);
                Log::info('Data collection completed for PDF', [
                    'total_records' => $dataCollection->count(),
                    'chunks_processed' => $chunkCount,
                    'time_taken_seconds' => round($endTime - $startTime, 2)
                ]);
                $pdfStartTime = microtime(true);
                Log::debug('Initializing DomPDF');
                $pdf = app('dompdf.wrapper');
                Log::debug('Loading view for PDF', ['view' => 'vehicle/report1']);
                $pdf->loadView('violations/report1', ['vehicles' => $dataCollection, 'columns_filter' => $filters]);
                Log::debug('PDF view loaded, streaming file');
                $stream = $pdf->stream('report1.pdf');
                Log::info('PDF generated successfully', ['time_taken_seconds' => round(microtime(true) - $pdfStartTime, 2)]);
                return $stream;
            } else {
                // CSV: Stream data to file manually
                // $csvStartTime = microtime(true);
                // $fileName = 'temp_violations_' . time() . '.csv';
                // $filePath = Storage::disk('public')->path($fileName);
                // // Get headings from VehiclesExport
                // $export = new VehiclesExport(collect([])); // Empty collection just for headings
                // $headings = $export->headings();
                // // Open file for writing
                // $file = fopen($filePath, 'w');
                // // Write headings (multi-row)
                // foreach ($headings as $row) {
                //     fputcsv($file, $row);
                // }
                // // Stream data in chunks
                // $chunkCount = 0;
                // Log::debug('Starting data streaming to CSV file');

                $maxRowsPerFile = 5000;
                $fileIndex = 1;
                $currentRow = 0;
                $files = [];
                $chunkSize = 5000;
                $chunkCount = 0;

                // $headings = (new VehiclesExport(collect([])))->headings();
                $export = new VehiclesExport(collect([])); // Empty collection just for headings
                $headings = $export->headings();

                $zipFileName = 'vehicles_report_' . time() . '.zip';
                // $zipFilePath = Storage::disk('public')->path($zipFileName);
                $zipFilePath = storage_path('app/' . $zipFileName);
                /* $zip = new ZipArchive;
                $zip->open($zipFilePath, ZipArchive::CREATE | ZipArchive::OVERWRITE); */
                $zip = new ZipArchive;
                if ($zip->open($zipFilePath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== TRUE) {
                    Log::error('Failed to create ZIP file');
                    return response()->json(['error' => 'Could not create zip file'], 500);
                }

                // $query->chunk(20000, function ($violations) use ($file, &$chunkCount) {
                // $chunkCount++;
                $query->chunk($chunkSize, function ($violations) use (&$currentRow, &$fileIndex, &$files, $headings, $zip, $maxRowsPerFile, &$chunkCount) {

                    $filePath = Storage::disk('public')->path('temp_vehicles_' . $fileIndex . '.csv');

                    if (!file_exists($filePath)) {
                        $file = fopen($filePath, 'w');

                        //(Excel fix)
                        fwrite($file, "\xEF\xBB\xBF");

                        // fputcsv($file, $headings);
                        foreach ($headings as $headingRow) {
                            fputcsv($file, $headingRow);
                        }
                    } else {
                        $file = fopen($filePath, 'a');
                    }

                    foreach ($violations as $violation) {
                        // Convert vehicle object to array matching heading order
                        $row = [
                            $violation->alert_type_id,
                            $violation->high_alert,
                            $violation->location_id,
                            $violation->location_id_name,
                            $violation->location_lat,
                            $violation->location_long,
                            $violation->camera_id,
                            $violation->camera_id_name,
                            $violation->extra_note,
                            $violation->anpr_snapped_dt,
                            $violation->anpr_reference_location_id,
                            $violation->anpr_reference_camera_id,
                            $violation->anpr_vehicle_speed,
                            $violation->anpr_vehicle_numplate,
                            $violation->anpr_vehicle_type,
                            $violation->anpr_vehicle_color,
                            $violation->anpr_vehicle_manufacturer,
                            $violation->anpr_vehicle_model,
                            $violation->anpr_violation_details,
                            $violation->anpr_snapped_photo_path,
                            $violation->anpr_numplate_photo_path,
                            $violation->anpr_video_url,
                            $violation->anpr_camera_1_lat,
                            $violation->anpr_camera_1_long,
                            $violation->anpr_camera_2_lat,
                            $violation->anpr_camera_2_long,
                            $violation->anpr_camera_3_lat,
                            $violation->anpr_camera_3_long,
                            $violation->anpr_vehicle_1_lat,
                            $violation->anpr_vehicle_1_long,
                            $violation->anpr_vehicle_2_lat,
                            $violation->anpr_vehicle_2_long,
                            $violation->anpr_vehicle_3_lat,
                            $violation->anpr_vehicle_3_long,
                            $violation->ex_book_number,
                            $violation->ex_registration_date,
                            $violation->ex_latest_tax_paid,
                            $violation->ex_chassis_number,
                            $violation->ex_manufacturer_name,
                            $violation->ex_engine_number,
                            $violation->ex_model_year,
                            $violation->ex_color,
                            $violation->ex_anpr_vehicle_type,
                            $violation->ex_owner_name,
                            $violation->ex_owner_address,
                            $violation->ex_owner_mobile_number,
                            $violation->ex_owner_type,
                            $violation->ex_cplc_status,
                            $violation->cro_id,
                            $violation->cro_criminal_name,
                            $violation->cro_similarity,
                            $violation->cro_snapped_photo_path,
                            $violation->cro_reference_photo_path,
                            $violation->cro_age,
                            $violation->cro_gender,
                            $violation->cro_details,
                            is_array($violation->violation_ids) ? json_encode($violation->violation_ids) : $violation->violation_ids,
                            $violation->violation_name,
                            $violation->violations_count,
                            $violation->latest_action_id,
                            $violation->latest_action_id_name,
                            $violation->latest_action_remarks,
                            is_array($violation->latest_action_medias) ? json_encode($violation->latest_action_medias) : $violation->latest_action_medias,
                            $violation->latest_action_user_id,
                            $violation->latest_action_user_id_name,
                            $violation->latest_action_dt,
                            $violation->latest_ack_user_id,
                            $violation->latest_ack_user_id_name,
                            $violation->latest_ack_dt,
                            $violation->latest_reviewed_by_user_id,
                            $violation->latest_reviewed_by_user_id_name,
                            $violation->latest_reviewed_datetime,
                            $violation->is_reviewed,
                            $violation->vehicle_action_count,
                            $violation->vehicle_ack_count,
                            $violation->vehicle_missed_count,
                            is_array($violation->missed_location_ids) ? json_encode($violation->missed_location_ids) : $violation->missed_location_ids,
                            is_array($violation->forward_location_ids) ? json_encode($violation->forward_location_ids) : $violation->forward_location_ids,
                            is_array($violation->feed_data) ? json_encode($violation->feed_data) : $violation->feed_data,
                            $violation->created_at,
                            $violation->updated_at,
                            $violation->avlc_crime,
                            $violation->avlc_status,
                            $violation->avlc_fir_num,
                            $violation->avlc_fir_date,
                            $violation->avlc_police_station,
                            $violation->avlc_registration_num
                        ];
                        // fputcsv($file, $row);
                        //Clean values for Excel
                        foreach ($row as &$value) {

                            if (is_array($value) || is_object($value)) {
                                $value = json_encode($value, JSON_UNESCAPED_UNICODE);
                            }

                            // remove line breaks
                            $value = str_replace(["\r", "\n"], ' ', $value);
                        }

                        fputcsv($file, $row);

                        $currentRow++;

                        if ($currentRow >= $maxRowsPerFile) {
                            fclose($file);
                            $zip->addFile($filePath, basename($filePath));
                            $files[] = $filePath;
                            $fileIndex++;
                            $currentRow = 0;
                            $file = fopen(Storage::disk('public')->path('temp_vehicles_' . $fileIndex . '.csv'), 'w');
                            // fputcsv($file, $headings);
                            fwrite($file, "\xEF\xBB\xBF");

                            // fputcsv($file, $headings);
                            foreach ($headings as $headingRow) {
                                fputcsv($file, $headingRow);
                            }
                        }
                    }
                    fclose($file);
                    Log::debug('Processed chunk for CSV', [
                        'chunk_number' => $chunkCount,
                        'records_in_chunk' => count($violations),
                        'memory_usage' => memory_get_peak_usage(true) / 1024 / 1024 . ' MB'
                    ]);
                });

                if ($currentRow > 0) {
                    $lastFilePath = Storage::disk('public')->path('temp_vehicles_' . $fileIndex . '.csv');
                    $zip->addFile($lastFilePath, basename($lastFilePath));
                    $files[] = $lastFilePath;
                }

                $zip->close();

                clearstatcache();

                if (!file_exists($zipFilePath)) {
                    Log::error('ZIP file missing after creation');
                    return response()->json(['error' => 'Zip file missing'], 500);
                }
                // Delete temporary CSV files after ZIP
                foreach ($files as $file) {
                    @unlink($file);
                }

                Log::info('CSV files zipped successfully', ['zip_file' => $zipFilePath]);

                // return response()->download($zipFilePath, 'vehicles_report.zip')->deleteFileAfterSend(true);

                return response()->download(
                    $zipFilePath,
                    'vehicles_report.zip',
                    [
                        'Content-Type' => 'application/zip',
                        'Content-Disposition' => 'attachment; filename="vehicles_report.zip"',
                    ]
                );


                // fclose($file);
                Log::info('CSV streaming completed', [
                    'chunks_processed' => $chunkCount,
                    'time_taken_seconds' => round(microtime(true) - $csvStartTime, 2)
                ]);
                // Return the file as a download response
                // return response()->download($filePath, 'vehicles.csv')->deleteFileAfterSend(true);
            }
        } catch (ModelNotFoundException $e) {
            Log::error('ModelNotFoundException occurred', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return $this->errorNotFound();
        } catch (\Illuminate\Database\QueryException $e) {
            Log::error('Database query exception occurred', [
                'message' => $e->getMessage(),
                'sql' => $e->getSql(),
                'bindings' => $e->getBindings(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json(['error' => 'Database error occurred'], 500);
        } catch (LaravelExcelException $e) {
            Log::error('Laravel Excel exception occurred', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'memory_usage' => memory_get_peak_usage(true) / 1024 / 1024 . ' MB'
            ]);
            return response()->json(['error' => 'Excel generation failed'], 500);
        } catch (\ErrorException $e) {
            Log::error('PHP ErrorException occurred', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json(['error' => 'Server error'], 500);
        } catch (\Exception $e) {
            Log::error('Unexpected error in reportDownload', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'memory_usage' => memory_get_peak_usage(true) / 1024 / 1024 . ' MB'
            ]);
            return response()->json(['error' => 'Unexpected error occurred'], 500);
        } finally {
            Log::info('reportDownload finished', ['memory_usage' => memory_get_peak_usage(true) / 1024 / 1024 . ' MB']);
        }
    }

    public function userReportDownload(Request $request)
    {
        ini_set('memory_limit', '12G');
        set_time_limit(0);

        try {
            Log::info('userReportDownload started', ['request' => $request->all()]);

            $filters = CommonHelper::filterEmptyValues($request->input('filters', []));
            if (empty($filters['user_id'])) {
                Log::warning('user_id filter missing');
                return response()->json(['error' => 'user_id filter is required'], 400);
            }

            $userIds = is_array($filters['user_id']) ? $filters['user_id'] : [$filters['user_id']];
            Log::info('User IDs to process', ['user_ids' => $userIds]);

            // Load all violation types
            $violationTypes = LookupViolationType::pluck('name', 'id')->toArray();
            Log::info('Loaded violation types', ['violationTypes' => $violationTypes]);

            // CSV Headers add karo Alert and Actions for each violation type
            $headers = ['Username', 'Assigned Location', 'Total Alerts', 'Total Actions', 'Overall Action %'];
            foreach ($violationTypes as $name) {
                $headers[] = $name . ' Alert';
                $headers[] = $name . ' Actions';
            }
            Log::info('CSV Headers prepared', ['headers' => $headers]);

            // Load users
            $users = User::whereIn('id', $userIds)->pluck('full_name', 'id');
            Log::info('Loaded users', ['users' => $users]);

            // Load user violations using Eloquent
            $userViolations = UserViolationNotification::whereIn('user_id', $userIds)
                ->with('violation')
                ->get()
                ->groupBy('user_id');
            Log::info('Loaded user violations', ['userViolations' => $userViolations->toArray()]);

            $rows = [];

            foreach ($userIds as $userId) {
                $username = $users[$userId] ?? 'N/A';
                Log::info("Processing user", ['user_id' => $userId, 'username' => $username]);

                // Initialize counts
                $counts = [];
                $actionCounts = [];
                foreach ($violationTypes as $name) {
                    $counts[$name] = 0;
                    $actionCounts[$name] = 0;
                }

                $totalAlerts = 0;
                $totalActions = 0;

                $records = $userViolations[$userId] ?? collect();
                Log::info('User records', ['count' => $records->count()]);

                foreach ($records as $record) {
                    $violation = $record->violation;
                    if (!$violation)
                        continue;

                    $violationIdsArray = $violation->violation_ids;
                    if (!is_array($violationIdsArray)) {
                        try {
                            $violationIdsArray = json_decode($violationIdsArray, true);
                        } catch (\Throwable $e) {
                            $violationIdsArray = [];
                        }
                    }
                    if (!is_array($violationIdsArray))
                        continue;

                    foreach ($violationIdsArray as $vId) {
                        $vName = $violationTypes[$vId] ?? null;
                        if (!$vName)
                            continue;

                        // Increment alert count
                        $counts[$vName]++;
                        $totalAlerts++;

                        // Count actions from vehicle_violation_actions table
                        $hasAction = VehicleViolationAction::where('user_id', $userId)
                            ->where('vehicle_violation_id', $violation->id)
                            ->exists();

                        if ($hasAction) {
                            $actionCounts[$vName]++;
                            $totalActions++;
                        }
                    }
                }

                $overallPercent = $totalAlerts > 0 ? round(($totalActions / $totalAlerts) * 100, 2) : 0;

                $row = [
                    $username,
                    '', // Assigned Location
                    $totalAlerts,
                    $totalActions,
                    $overallPercent . '%'
                ];

                // Fill Alert + Actions columns
                foreach ($violationTypes as $name) {
                    $row[] = $counts[$name];       // Alert
                    $row[] = $actionCounts[$name]; // Actions
                }

                $rows[] = $row;
                Log::info('User row prepared', ['row' => $row]);
            }

            Log::info('All rows prepared', ['rows_count' => count($rows)]);

            // CSV & ZIP generation
            $fileName = 'user_report_' . time() . '.csv';
            $filePath = Storage::disk('public')->path($fileName);
            $file = fopen($filePath, 'w');
            fwrite($file, "\xEF\xBB\xBF"); // UTF-8 BOM
            fputcsv($file, $headers);

            foreach ($rows as $row) {
                foreach ($row as &$value) {
                    if (is_array($value) || is_object($value))
                        $value = json_encode($value);
                    $value = str_replace(["\n", "\r"], ' ', $value);
                }
                fputcsv($file, $row);
            }
            fclose($file);

            $zipName = 'user_report_' . time() . '.zip';
            $zipPath = Storage::disk('public')->path($zipName);
            $zip = new ZipArchive();
            $zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE);
            $zip->addFile($filePath, basename($filePath));
            $zip->close();
            @unlink($filePath);

            Log::info('Report generated successfully', ['zipPath' => $zipPath]);

            return response()->download($zipPath, 'user_report.zip', [
                'Content-Type' => 'application/zip'
            ])->deleteFileAfterSend(true);
        } catch (\Throwable $e) {
            Log::error('userReportDownload error', [
                'msg' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json(['error' => 'Report generation failed'], 500);
        }
    }
    public function applyListFilter(Builder &$query, &$filters): void
    {
        $user = Auth::user();

        if ($user && !empty($user->location_ids)) {
            $query->whereIn('location_id', $user->location_ids);
        }

        $from = null;
        $to = null;

        if (!empty($filters['anpr_snapped_dt_from'])) {
            $from = Carbon::parse($filters['anpr_snapped_dt_from'])->startOfDay();
            $to = Carbon::parse($filters['anpr_snapped_dt_to'])->endOfDay();
        }

        $from ??= Arr::get($filters, 'anpr_snapped_dt_from')
            ? Carbon::parse($filters['anpr_snapped_dt_from'])->startOfDay()
            : (Arr::get($filters, 'anpr_snapped_dt_from')
                ? Carbon::parse($filters['anpr_snapped_dt_from'])->startOfDay()
                : (Arr::get($filters, 'anpr_snapped_dt_from')
                    ? Carbon::parse($filters['anpr_snapped_dt_from'])->startOfDay()
                    : null
                )
            );

        $to ??= Arr::get($filters, 'anpr_snapped_dt_to')
            ? Carbon::parse($filters['anpr_snapped_dt_to'])->endOfDay()
            : (Arr::get($filters, 'anpr_snapped_dt_to')
                ? Carbon::parse($filters['anpr_snapped_dt_to'])->endOfDay()
                : (Arr::get($filters, 'anpr_snapped_dt_to')
                    ? Carbon::parse($filters['anpr_snapped_dt_to'])->endOfDay()
                    : null
                )
            );

        if ($from && $to) {
            $query->whereBetween('anpr_snapped_dt', [$from, $to]);
        } elseif ($from) {
            $query->where('anpr_snapped_dt', '>=', $from);
        } elseif ($to) {
            $query->where('anpr_snapped_dt', '<=', $to);
        } else {
            $query->whereBetween('anpr_snapped_dt', [
                Carbon::today()->startOfDay(),
                Carbon::today()->endOfDay(),
            ]);
        }

        $userIds = !empty($filters['user_id']) ? (is_array($filters['user_id']) ? $filters['user_id'] : [$filters['user_id']]) : [];
        $violationIds = [];

        if (!empty($userIds)) {
            $violationIds = UserViolationNotification::whereIn('user_id', $userIds)
                ->pluck('violation_id')
                ->toArray();
        }

        if (!empty($violationIds)) {
            $query->whereIn('id', $violationIds);
        }


        if (!empty($filters['violation_ids']) && is_array($filters['violation_ids'])) {
            $query->whereHas('violations', function ($q) use ($filters) {
                $q->whereIn('lookup_violation_types.id', $filters['violation_ids']);
            });
        }


        if (!empty($filters['location_id'])) {
            is_array($filters['location_id'])
                ? $query->whereIn('location_id', $filters['location_id'])
                : $query->where('location_id', $filters['location_id']);
        }

        if (!empty($filters['action_id'])) {
            is_array($filters['action_id'])
                ? $query->whereIn('latest_action_id', $filters['action_id'])
                : $query->where('latest_action_id', $filters['action_id']);
        }

        if (isset($filters['is_action_taken']) && ($filters['is_action_taken'] === true || $filters['is_action_taken'] === 1)) {
            $query->whereNotNull('latest_action_id');
        }
        if (isset($filters['is_acknowledge_taken']) && ($filters['is_acknowledge_taken'] === true || $filters['is_acknowledge_taken'] === 1)) {
            $query->whereNotNull('latest_ack_user_id');
        }

        // $dropdownFilters = [
        //     'anpr_vehicle_manufacturer',
        //     'anpr_vehicle_color',
        //     'ex_anpr_vehicle_type',
        //     'ex_model_year',
        //     'ex_owner_type',
        //     'ex_cplc_status',
        // ];

        // foreach ($dropdownFilters as $field) {

        //     if (!empty($filters[$field])) {

        //         is_array($filters[$field])
        //             ? $query->whereIn($field, $filters[$field])
        //             : $query->where($field, $filters[$field]);
        //     }
        // }

        $directMatchFields = [
            'alert_type_id',
            'high_alert',
            'anpr_vehicle_speed',
            'ex_registration_date',
            'ex_model_year',
            'ex_color',
            'ex_anpr_vehicle_type',
            'ex_last_tax_paid',
            'is_forwarded',
            'is_reviewed',
            // 'cro_similarity',
            // 'anpr_vehicle_manufacturer',
            // 'anpr_vehicle_color',
            // 'ex_anpr_vehicle_type',
            // 'ex_model_year',
            // 'ex_owner_type',
            // 'ex_cplc_status',
        ];

        // foreach ($directMatchFields as $field) {
        //     if (Arr::has($filters, $field) && $filters[$field] !== '') {
        //         $query->where($field, $filters[$field]);
        //     }
        // }

        foreach ($directMatchFields as $field) {
            if (!empty($filters[$field])) {
                if (is_array($filters[$field])) {
                    $query->whereIn($field, $filters[$field]);
                } else {
                    $query->where($field, $filters[$field]);
                }
            }
        }


        $likeFields = [
            'location_id_name',
            'anpr_vehicle_type',
            'anpr_vehicle_numplate',
            'anpr_vehicle_color',
            'anpr_vehicle_manufacturer',
            'ex_book_number',
            'anpr_vehicle_model',
            'ex_latest_tax_paid',
            'ex_chassis_number',
            'ex_manufacturer_name',
            'ex_engine_number',
            'ex_owner_name',
            'ex_owner_address',
            'ex_owner_mobile_number',
            'ex_owner_type',
            'ex_cplc_status',
            'cro_id',
            'cro_criminal_name',
            'cro_age',
            'cro_gender',
            'cro_similarity',
        ];

        // foreach ($likeFields as $field) {
        //     if (!empty($filters[$field])) {
        //         $query->where($field, 'LIKE', "%{$filters[$field]}%");
        //     }
        // }

        foreach ($likeFields as $field) {

            if (!empty($filters[$field])) {

                // Multiple values
                if (is_array($filters[$field])) {
                    $query->where(function ($q) use ($field, $filters) {
                        foreach ($filters[$field] as $value) {
                            if ($value !== null && $value !== '') {
                                $q->orWhere($field, 'LIKE', "%{$value}%");
                            }
                        }
                    });
                }
                // Single value
                else {
                    $query->where($field, 'LIKE', "%{$filters[$field]}%");
                }
            }
        }


        $query->getQuery()->orders = null;
        $query->orderBy('anpr_snapped_dt', 'desc');

        // $query->with(['actions.action']);

        /*
        Log::debug('Violation Filter SQL', [
            'sql' => $query->toSql(),
            'bindings' => $query->getBindings(),
        ]);
        */
    }


    public function getUniqueManufacturers()
    {
        try {
            $manufacturersRaw = DB::table('violations')
                ->select('anpr_vehicle_manufacturer')
                ->whereNotNull('anpr_vehicle_manufacturer')
                ->where('anpr_vehicle_manufacturer', '!=', '')
                ->distinct()
                ->orderBy('anpr_vehicle_manufacturer')
                ->get();
            // Format into id-name structure
            $manufacturers = $manufacturersRaw->values()->map(function ($item, $index) {
                return [
                    'id' => $index + 1,
                    'name' => $item->anpr_vehicle_manufacturer
                ];
            });
            return response()->json([
                'success' => true,
                'message' => 'Unique vehicle manufacturers fetched successfully.',
                'data' => $manufacturers
            ], 200);
        } catch (Exception $e) {
            Log::error('Error fetching vehicle manufacturers: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Something went wrong while fetching manufacturers.',
                'error' => $e->getMessage()
            ], 500);
        }
    }
    public function getUniqueVehicleColor()
    {
        try {
            $manufacturersRaw = DB::table('violations')
                ->select('anpr_vehicle_color')
                ->whereNotNull('anpr_vehicle_color')
                ->where('anpr_vehicle_color', '!=', '')
                ->distinct()
                ->orderBy('anpr_vehicle_color')
                ->get();
            // Format into id-name structure
            $manufacturers = $manufacturersRaw->values()->map(function ($item, $index) {
                return [
                    'id' => $index + 1,
                    'name' => $item->anpr_vehicle_color
                ];
            });
            return response()->json([
                'success' => true,
                'message' => 'Unique vehicle manufacturers fetched successfully.',
                'data' => $manufacturers
            ], 200);
        } catch (Exception $e) {
            Log::error('Error fetching vehicle manufacturers: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Something went wrong while fetching manufacturers.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function getUniqueVehicleType()
    {
        try {
            $typeRaw = DB::table('violations')
                ->select('ex_anpr_vehicle_type')
                ->whereNotNull('ex_anpr_vehicle_type')
                ->where('ex_anpr_vehicle_type', '!=', '')
                ->distinct()
                ->orderBy('ex_anpr_vehicle_type')
                ->get();
            // Format into id-name structure
            $type = $typeRaw->values()->map(function ($item, $index) {
                return [
                    'id' => $index + 1,
                    'name' => $item->ex_anpr_vehicle_type
                ];
            });
            return response()->json([
                'success' => true,
                'message' => 'Unique vehicle types fetched successfully.',
                'data' => $type
            ], 200);
        } catch (Exception $e) {
            Log::error('Error fetching vehicle types: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Something went wrong while fetching types.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function getUniqueVehicleModel()
    {
        try {
            $modelRaw = DB::table('violations')
                ->select('ex_model_year')
                ->whereNotNull('ex_model_year')
                ->where('ex_model_year', '!=', '')
                ->distinct()
                ->orderBy('ex_model_year')
                ->get();
            // Format into id-name structure
            $model = $modelRaw->values()->map(function ($item, $index) {
                return [
                    'id' => $index + 1,
                    'name' => $item->ex_model_year
                ];
            });
            return response()->json([
                'success' => true,
                'message' => 'Unique vehicle models fetched successfully.',
                'data' => $model
            ], 200);
        } catch (Exception $e) {
            Log::error('Error fetching vehicle models: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Something went wrong while fetching models.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function getUniqueVehicleOwnerType()
    {
        try {
            $ownerTypeRaw = DB::table('violations')
                ->select('ex_owner_type')
                ->whereNotNull('ex_owner_type')
                ->where('ex_owner_type', '!=', '')
                ->distinct()
                ->orderBy('ex_owner_type')
                ->get();
            // Format into id-name structure
            $ownerType = $ownerTypeRaw->values()->map(function ($item, $index) {
                return [
                    'id' => $index + 1,
                    'name' => $item->ex_owner_type
                ];
            });
            return response()->json([
                'success' => true,
                'message' => 'Unique vehicle ownerTypes fetched successfully.',
                'data' => $ownerType
            ], 200);
        } catch (Exception $e) {
            Log::error('Error fetching vehicle ownerTypes: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Something went wrong while fetching ownerTypes.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function getUniqueVehicleCplcStatus()
    {
        try {
            $CplcStatusRaw = DB::table('violations')
                ->select('ex_cplc_status')
                ->whereNotNull('ex_cplc_status')
                ->where('ex_cplc_status', '!=', '')
                ->distinct()
                ->orderBy('ex_cplc_status')
                ->get();
            // Format into id-name structure
            $CplcStatus = $CplcStatusRaw->values()->map(function ($item, $index) {
                return [
                    'id' => $index + 1,
                    'name' => $item->ex_cplc_status
                ];
            });
            return response()->json([
                'success' => true,
                'message' => 'Unique vehicle CplcStatus fetched successfully.',
                'data' => $CplcStatus
            ], 200);
        } catch (Exception $e) {
            Log::error('Error fetching vehicle CplcStatus: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Something went wrong while fetching CplcStatus.',
                'error' => $e->getMessage()
            ], 500);
        }
    }
    function generateRandomLatLong($latMin, $latMax, $longMin, $longMax, $decimals = 8)
    {
        return [
            'lat' => number_format(mt_rand($latMin * pow(10, $decimals), $latMax * pow(10, $decimals)) / pow(10, $decimals), $decimals),
            'long' => number_format(mt_rand($longMin * pow(10, $decimals), $longMax * pow(10, $decimals)) / pow(10, $decimals), $decimals),
        ];
    }
    function generateRandomCoordinate($min, $max, $decimals = 8)
    {
        return number_format(mt_rand($min * pow(10, $decimals), $max * pow(10, $decimals)) / pow(10, $decimals), $decimals);
    }
}
