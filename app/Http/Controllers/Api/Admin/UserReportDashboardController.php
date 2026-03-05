<?php

namespace App\Http\Controllers\Api\Admin;

use App\Helpers\CommonHelper;
use App\Http\Controllers\Api\BaseController;
use App\Models\LookupViolationType;
use App\Models\User;
use App\Models\UserViolationNotification;
use App\Models\VehicleViolationAction;
use App\Models\Location;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Throwable;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class UserReportDashboardController extends BaseController
{
    public function __construct()
    {
        parent::__construct(User::class);
    }

    // public function userWiseAlertHandlingReport(Request $request): JsonResponse
    // {
    //     try {
    //         Log::info('userWiseAlertHandlingReport START', ['request' => $request->all()]);

    //         $page = (int) ($request->page ?? 1);
    //         $page_size = (int) ($request->page_size ?? 500);
    //         $filters = [];
    //         extract(CommonHelper::filterEmptyValues($request->all()));

    //         if ($page_size < 0 || $page_size > BaseController::$MAX_PAGE_SIZE) {
    //             $page_size = BaseController::$MAX_PAGE_SIZE;
    //         }

    //         //Users who received alerts
    //         $userQuery = User::whereIn('id', function ($q) use ($filters) {
    //             $q->select('user_id')
    //                 ->from('user_violation_notifications')
    //                 ->when(!empty($filters['start_from']), fn($q2) => $q2->whereDate('notified_at', '>=', $filters['start_from']))
    //                 ->when(!empty($filters['start_to']), fn($q2) => $q2->whereDate('notified_at', '<=', $filters['start_to']))
    //                 ->distinct();
    //         });

    //         $this->applyListFilter($userQuery, $filters);

    //         //sorting
    //         $sort_by = $request->sort_by ?? [['field' => 'id', 'order' => 'desc']];
    //         foreach ($sort_by as $sort) {
    //             if (!empty($sort['field']) && !empty($sort['order'])) {
    //                 $userQuery->orderBy($sort['field'], $sort['order']);
    //             }
    //         }

    //         $totalRecords = $userQuery->count();

    //         //Lazy-load users for this page
    //         $users = $userQuery->skip(($page - 1) * $page_size)->take($page_size)->get();
    //         if ($users->isEmpty()) {
    //             return $this->sendOk([
    //                 'request_param' => $request->all(),
    //                 'current_page' => $page,
    //                 'data' => [],
    //                 'per_page' => $page_size,
    //                 'total' => 0,
    //                 'first_page_url' => url()->current() . '?page=1',
    //                 'last_page' => 0,
    //                 'links' => [],
    //                 'next_page_url' => null,
    //                 'prev_page_url' => null,
    //                 'from' => null,
    //                 'to' => null
    //             ]);
    //         }

    //         $userIds = $users->pluck('id')->toArray();

    //         //Violation Types
    //         $violationQuery = LookupViolationType::query();
    //         if (!empty($filters['violation_category_id'])) {
    //             $violationQuery->whereIn('violation_category_id', (array)$filters['violation_category_id']);
    //         }
    //         if (!empty($filters['violation_ids'])) {
    //             $violationQuery->whereIn('id', (array)$filters['violation_ids']);
    //         }
    //         $violationTypes = $violationQuery->pluck('name', 'id')->toArray();
    //         $violationTypeIds = array_keys($violationTypes);

    //         // preload actions per user
    //         $actionsMap = [];
    //         VehicleViolationAction::whereIn('user_id', $userIds)
    //             ->select('user_id', 'vehicle_violation_id')
    //             ->chunk(1000, function ($chunk) use (&$actionsMap) {
    //                 foreach ($chunk as $row) {
    //                     $actionsMap[$row->user_id][] = $row->vehicle_violation_id;
    //                 }
    //             });

    //         //Process users one by one
    //         $response = [];
    //         foreach ($users as $user) {
    //             $counts = array_fill_keys($violationTypeIds, 0);
    //             $actionCounts = array_fill_keys($violationTypeIds, 0);
    //             $totalAlerts = 0;
    //             $totalActions = 0;

    //             $filterViolationIds = !empty($filters['violation_ids'])
    //                 ? array_map('intval', (array)$filters['violation_ids'])
    //                 : [];

    //             //Fetch alerts for this user in chunks
    //             UserViolationNotification::where('user_id', $user->id)
    //                 ->with('violation:id,violation_ids')
    //                 ->when(!empty($filters['start_from']), fn($q) => $q->whereDate('notified_at', '>=', $filters['start_from']))
    //                 ->when(!empty($filters['start_to']), fn($q) => $q->whereDate('notified_at', '<=', $filters['start_to']))
    //                 // ->when(!empty($filters['violation_ids']), function ($q) use ($filters) {

    //                 //     $filterViolationIds = array_map('intval', (array) $filters['violation_ids']);

    //                 //     $q->whereHas('violation', function ($q2) use ($filterViolationIds) {

    //                 //         $conditions = collect($filterViolationIds)
    //                 //             ->map(fn($id) => "JSON_CONTAINS(CAST(violation_ids AS JSON), '{$id}')")
    //                 //             ->implode(' OR ');

    //                 //         $q2->whereRaw("($conditions)");
    //                 //     });
    //                 // })

    //                 ->chunk(1000, function ($alertsChunk) use (&$counts, &$actionCounts, &$totalAlerts, &$totalActions, $user, $actionsMap, $violationTypeIds) {
    //                     foreach ($alertsChunk as $record) {
    //                         $violation = $record->violation;
    //                         if (!$violation) continue;

    //                         //handle string or array
    //                         // $violationIdsArray = [];
    //                         // if (is_string($violation->violation_ids)) {
    //                         //     $violationIdsArray = json_decode($violation->violation_ids, true) ?: [];
    //                         // } elseif (is_array($violation->violation_ids)) {
    //                         //     $violationIdsArray = $violation->violation_ids;
    //                         // }


    //                         $violationIdsArray = is_array($violation->violation_ids)
    //                             ? $violation->violation_ids
    //                             : (json_decode($violation->violation_ids, true) ?: []);

    //                         foreach ($violationIdsArray as $vId) {
    //                             $vId = (int)$vId;

    //                             // Apply violation_ids filter safely here
    //                             if (
    //                                 !empty($filterViolationIds) &&
    //                                 !in_array($vId, $filterViolationIds, true)
    //                             ) {
    //                                 continue;
    //                             }

    //                             if (!in_array($vId, $violationTypeIds, true)) {
    //                                 continue;
    //                             }
    //                             // if (!in_array($vId, $violationTypeIds)) continue;
    //                             $counts[$vId]++;
    //                             $totalAlerts++;

    //                             if (isset($actionsMap[$user->id]) && in_array($vId, $actionsMap[$user->id])) {
    //                                 $actionCounts[$vId]++;
    //                                 $totalActions++;
    //                             }
    //                         }
    //                     }
    //                 });


    //             $overallPercent = $totalAlerts > 0 ? round(($totalActions / $totalAlerts) * 100, 2) : 0;
    //             $mannedTime = ($user->last_login && $user->last_logout)
    //                 ? Carbon::parse($user->last_login)->diff(Carbon::parse($user->last_logout))->format('%H:%I:%S')
    //                 : null;

    //             $userLocationIds = is_array($user->location_ids)
    //                 ? $user->location_ids
    //                 : (json_decode($user->location_ids, true) ?: []);

    //             $filteredLocationIds = !empty($filters['location_id'])
    //                 ? array_intersect($userLocationIds, array_map('intval', (array)$filters['location_id']))
    //                 : $userLocationIds;

    //             $assignedLocations = Location::whereIn('id', $filteredLocationIds)
    //                 ->get(['id', 'name'])
    //                 ->map(fn($loc) => ['id' => $loc->id, 'name' => $loc->name])
    //                 ->toArray();

    //             $response[] = [
    //                 'user_id' => $user->id,
    //                 'username' => $user->full_name,
    //                 'assigned_location' => $assignedLocations,
    //                 'posting' => $user->posting_id_name,
    //                 'unit' => $user->unit_id_name,
    //                 'district' => $user->district_id_name,
    //                 'last_login' => $user->last_login,
    //                 'last_logout' => $user->last_logout,
    //                 'manned_time' => $mannedTime,
    //                 'total_alerts' => $totalAlerts,
    //                 'total_actions' => $totalActions,
    //                 'overall_action_percentage' => $overallPercent,
    //                 'violations' => array_map(fn($id, $name) => [
    //                     'violation_type_id' => $id,
    //                     'violation_type_name' => $name,
    //                     'alert_count' => $counts[$id] ?? 0,
    //                     'action_count' => $actionCounts[$id] ?? 0
    //                 ], $violationTypeIds, $violationTypes)
    //             ];
    //         }

    //         $last_page = (int) ceil($totalRecords / $page_size);
    //         $from = $totalRecords > 0 ? (($page - 1) * $page_size + 1) : null;
    //         $to = $totalRecords > 0 ? ($from + $users->count() - 1) : null;

    //         $links = [];
    //         for ($i = 1; $i <= $last_page; $i++) {
    //             $links[] = ['url' => url()->current() . '?page=' . $i, 'label' => (string)$i, 'active' => $i == $page];
    //         }

    //         Log::info('userWiseAlertHandlingReport END SUCCESS');

    //         return $this->sendOk([
    //             'request_param' => $request->all(),
    //             'current_page' => $page,
    //             'data' => $response,
    //             'first_page_url' => url()->current() . '?page=1',
    //             'from' => $from,
    //             'last_page' => $last_page,
    //             'last_page_url' => url()->current() . '?page=' . $last_page,
    //             'links' => $links,
    //             'next_page_url' => $page < $last_page ? url()->current() . '?page=' . ($page + 1) : null,
    //             'path' => url()->current(),
    //             'per_page' => $page_size,
    //             'prev_page_url' => $page > 1 ? url()->current() . '?page=' . ($page - 1) : null,
    //             'to' => $to,
    //             'total' => $totalRecords
    //         ]);
    //     } catch (Throwable $e) {
    //         Log::error('userWiseAlertHandlingReport ERROR', [
    //             'message' => $e->getMessage(),
    //             'line' => $e->getLine(),
    //             'file' => $e->getFile(),
    //             'trace' => $e->getTraceAsString()
    //         ]);
    //         return $this->sendInternalServerError($e);
    //     }
    // }



    public function userWiseAlertHandlingReport(Request $request): JsonResponse
    {
        try {

            $page = (int) ($request->page ?? 1);
            $page_size = (int) ($request->page_size ?? 50);

            $filters = [];
            extract(CommonHelper::filterEmptyValues($request->all()));

            if ($page_size < 0 || $page_size > BaseController::$MAX_PAGE_SIZE) {
                $page_size = BaseController::$MAX_PAGE_SIZE;
            }

            //Users
            $userQuery = User::select(
                'id',
                'full_name',
                'location_ids',
                'last_login',
                'last_logout',
                'posting_id_name',
                'unit_id_name',
                'district_id_name'
            )
                ->whereIn('id', function ($q) use ($filters) {
                    $q->select('user_id')
                        ->from('user_violation_notifications')
                        ->when(
                            !empty($filters['start_from']),
                            fn($q2) => $q2->where('notified_at', '>=', $filters['start_from'] . ' 00:00:00')
                        )
                        ->when(
                            !empty($filters['start_to']),
                            fn($q2) => $q2->where('notified_at', '<=', $filters['start_to'] . ' 23:59:59')
                        )
                        ->distinct();
                });

            $this->applyListFilter($userQuery, $filters);

            $totalRecords = $userQuery->count();

            $users = $userQuery
                ->orderByDesc('id')
                ->skip(($page - 1) * $page_size)
                ->take($page_size)
                ->get();

            if ($users->isEmpty()) {
                return $this->sendOk([
                    'current_page' => $page,
                    'data' => [],
                    'per_page' => $page_size,
                    'total' => 0
                ]);
            }

            $userIds = $users->pluck('id')->toArray();

            //Violation Types
            $violationTypes = LookupViolationType::pluck('name', 'id')->toArray();
            $violationTypeIds = array_keys($violationTypes);

            //Load Notifications
            $notificationsQuery = DB::table('user_violation_notifications as uvn')
                ->join('violations as v', 'uvn.violation_id', '=', 'v.id')
                ->whereIn('uvn.user_id', $userIds)
                ->when(
                    !empty($filters['start_from']),
                    fn($q) => $q->where('uvn.notified_at', '>=', $filters['start_from'] . ' 00:00:00')
                )
                ->when(
                    !empty($filters['start_to']),
                    fn($q) => $q->where('uvn.notified_at', '<=', $filters['start_to'] . ' 23:59:59')
                )
                ->select('uvn.user_id', 'v.violation_ids')
                ->orderBy('uvn.user_id');

            //Load Actions
            $actions = DB::table('vehicle_violation_actions as vva')
                ->join('violations as v', 'vva.vehicle_violation_id', '=', 'v.id')
                ->whereIn('vva.user_id', $userIds)
                ->select('vva.user_id', 'v.violation_ids')
                ->get()
                ->groupBy('user_id');

            //Preload Locations
            $allLocationIds = [];
            foreach ($users as $user) {
                $ids = is_array($user->location_ids)
                    ? $user->location_ids
                    : (json_decode($user->location_ids, true) ?: []);
                $allLocationIds = array_merge($allLocationIds, $ids);
            }

            $locations = Location::whereIn('id', array_unique($allLocationIds))
                ->pluck('name', 'id');

            //Initialize Counters
            $userStats = [];
            $userAlertTracker = [];

            foreach ($users as $user) {
                $userStats[$user->id] = [
                    'counts' => array_fill_keys($violationTypeIds, 0),
                    'actionCounts' => array_fill_keys($violationTypeIds, 0),
                    'totalAlerts' => 0,
                    'totalActions' => 0,
                ];
                $userAlertTracker[$user->id] = [];
            }

            //Process Notifications
            foreach ($notificationsQuery->cursor() as $record) {

                $violationIdsArray = is_array($record->violation_ids)
                    ? $record->violation_ids
                    : (json_decode($record->violation_ids, true) ?: []);

                foreach ($violationIdsArray as $vId) {

                    $vId = (int)$vId;

                    if (!in_array($vId, $violationTypeIds, true)) continue;

                    $alertKey = $record->user_id . '_' . $vId . '_' . uniqid();
                    $userAlertTracker[$record->user_id][$alertKey] = [
                        'violation_id' => $vId,
                        'action_counted' => false
                    ];

                    $userStats[$record->user_id]['counts'][$vId]++;
                    $userStats[$record->user_id]['totalAlerts']++;
                }
            }

            foreach ($actions as $userId => $userActions) {
                foreach ($userActions as $actionRow) {

                    $actionViolationIds = is_array($actionRow->violation_ids)
                        ? $actionRow->violation_ids
                        : (json_decode($actionRow->violation_ids, true) ?: []);

                    foreach ($actionViolationIds as $vId) {
                        $vId = (int)$vId;

                        if (!isset($userAlertTracker[$userId])) continue;

                        // Find the first unmatched alert for this violation
                        foreach ($userAlertTracker[$userId] as $key => &$alert) {
                            if ($alert['violation_id'] === $vId && !$alert['action_counted']) {
                                $alert['action_counted'] = true;

                                // Increment counts for this alert only once
                                $userStats[$userId]['actionCounts'][$vId]++;
                                $userStats[$userId]['totalActions']++;
                                break;
                            }
                        }
                        unset($alert); // Avoid reference issues
                    }
                }
            }

            //Build Response
            $response = [];

            foreach ($users as $user) {

                $stats = $userStats[$user->id];

                $overallPercent = $stats['totalAlerts'] > 0
                    ? round(($stats['totalActions'] / $stats['totalAlerts']) * 100, 2)
                    : 0;

                $userLocationIds = is_array($user->location_ids)
                    ? $user->location_ids
                    : (json_decode($user->location_ids, true) ?: []);

                $assignedLocations = collect($userLocationIds)
                    ->map(fn($id) => [
                        'id' => $id,
                        'name' => $locations[$id] ?? null
                    ])
                    ->filter(fn($loc) => $loc['name'] !== null)
                    ->values()
                    ->toArray();

                $response[] = [
                    'user_id' => $user->id,
                    'username' => $user->full_name,
                    'assigned_location' => $assignedLocations,
                    'posting' => $user->posting_id_name,
                    'unit' => $user->unit_id_name,
                    'district' => $user->district_id_name,
                    'last_login' => $user->last_login,
                    'last_logout' => $user->last_logout,
                    'manned_time' => ($user->last_login && $user->last_logout)
                        ? Carbon::parse($user->last_login)
                        ->diff(Carbon::parse($user->last_logout))
                        ->format('%H:%I:%S')
                        : null,
                    'total_alerts' => $stats['totalAlerts'],
                    'total_actions' => $stats['totalActions'],
                    'overall_action_percentage' => $overallPercent,
                    'violations' => array_map(
                        fn($id, $name) => [
                            'violation_type_id' => $id,
                            'violation_type_name' => $name,
                            'alert_count' => $stats['counts'][$id] ?? 0,
                            'action_count' => $stats['actionCounts'][$id] ?? 0
                        ],
                        $violationTypeIds,
                        $violationTypes
                    )
                ];
            }

            return $this->sendOk([
                'current_page' => $page,
                'data' => $response,
                'per_page' => $page_size,
                'total' => $totalRecords
            ]);
        } catch (Throwable $e) {

            Log::error('userWiseAlertHandlingReport ERROR', [
                'message' => $e->getMessage(),
                'line' => $e->getLine(),
                'file' => $e->getFile(),
            ]);

            return $this->sendInternalServerError($e);
        }
    }

    public function downloadUserWiseAlertHandlingReport(Request $request)
    {
        set_time_limit(0);

        try {

            Log::info("Download started", ['request' => $request->all()]);

            $filters = [];
            extract(CommonHelper::filterEmptyValues($request->all()));

            //Get Users
            $userQuery = User::select(
                'id',
                'full_name',
                'location_ids',
                'last_login',
                'last_logout',
                'posting_id_name',
                'unit_id_name',
                'district_id_name'
            )
                ->whereIn('id', function ($q) use ($filters) {
                    $q->select('user_id')
                        ->from('user_violation_notifications')
                        ->when(
                            !empty($filters['start_from']),
                            fn($q2) => $q2->where('notified_at', '>=', $filters['start_from'] . ' 00:00:00')
                        )
                        ->when(
                            !empty($filters['start_to']),
                            fn($q2) => $q2->where('notified_at', '<=', $filters['start_to'] . ' 23:59:59')
                        )
                        ->distinct();
                });

            $this->applyListFilter($userQuery, $filters);

            $users = $userQuery->get();

            if ($users->isEmpty()) {
                return response()->json(['message' => 'No data found'], 404);
            }

            $userIds = $users->pluck('id')->toArray();

            //Violation Types
            $violationQuery = LookupViolationType::query();

            if (!empty($filters['violation_category_id'])) {
                $violationQuery->whereIn('violation_category_id', (array)$filters['violation_category_id']);
            }

            if (!empty($filters['violation_ids'])) {
                $violationQuery->whereIn('id', (array)$filters['violation_ids']);
            }

            $violationTypes = $violationQuery->pluck('name', 'id')->toArray();
            $violationTypeIds = array_keys($violationTypes);

            //Load ALL Notificatios
            $notificationsQuery = DB::table('user_violation_notifications as uvn')
                ->join('violations as v', 'uvn.violation_id', '=', 'v.id')
                ->whereIn('uvn.user_id', $userIds)
                ->when(
                    !empty($filters['start_from']),
                    fn($q) => $q->where('uvn.notified_at', '>=', $filters['start_from'] . ' 00:00:00')
                )
                ->when(
                    !empty($filters['start_to']),
                    fn($q) => $q->where('uvn.notified_at', '<=', $filters['start_to'] . ' 23:59:59')
                )
                ->select('uvn.user_id', 'v.violation_ids')
                ->orderBy('uvn.user_id');

            // Load Actions
            $actions = DB::table('vehicle_violation_actions as vva')
                ->join('violations as v', 'vva.vehicle_violation_id', '=', 'v.id')
                ->whereIn('vva.user_id', $userIds)
                ->select('vva.user_id', 'v.violation_ids')
                ->get()
                ->groupBy('user_id');


            //Preload ALL Locations
            $allLocationIds = [];

            foreach ($users as $user) {
                $ids = is_array($user->location_ids)
                    ? $user->location_ids
                    : (json_decode($user->location_ids, true) ?: []);
                $allLocationIds = array_merge($allLocationIds, $ids);
            }

            $locations = Location::whereIn('id', array_unique($allLocationIds))
                ->pluck('name', 'id');

            //Initialize Counters
            $userStats = [];
            $userAlertTracker = [];

            foreach ($users as $user) {
                $userStats[$user->id] = [
                    'counts' => array_fill_keys($violationTypeIds, 0),
                    'actionCounts' => array_fill_keys($violationTypeIds, 0),
                    'totalAlerts' => 0,
                    'totalActions' => 0,
                ];
                $userAlertTracker[$user->id] = [];
            }

            //Process Notifications
            foreach ($notificationsQuery->cursor() as $record) {

                $violationIdsArray = is_array($record->violation_ids)
                    ? $record->violation_ids
                    : (json_decode($record->violation_ids, true) ?: []);

                foreach ($violationIdsArray as $vId) {

                    $vId = (int)$vId;

                    if (!in_array($vId, $violationTypeIds, true)) continue;
                    $alertKey = $record->user_id . '_' . $vId . '_' . uniqid();
                    $userAlertTracker[$record->user_id][$alertKey] = [
                        'violation_id' => $vId,
                        'action_counted' => false
                    ];

                    $userStats[$record->user_id]['counts'][$vId]++;
                    $userStats[$record->user_id]['totalAlerts']++;
                }
            }

            // Process Actions correctly
            foreach ($actions as $userId => $userActions) {
                foreach ($userActions as $actionRow) {
                    $actionViolationIds = is_array($actionRow->violation_ids) ? $actionRow->violation_ids : (json_decode($actionRow->violation_ids, true) ?: []);
                    foreach ($actionViolationIds as $vId) {
                        $vId = (int)$vId;
                        if (!isset($userAlertTracker[$userId])) continue;

                        foreach ($userAlertTracker[$userId] as $key => &$alert) {
                            if ($alert['violation_id'] === $vId && !$alert['action_counted']) {
                                $alert['action_counted'] = true;
                                $userStats[$userId]['actionCounts'][$vId]++;
                                $userStats[$userId]['totalActions']++;
                                break;
                            }
                        }
                        unset($alert);
                    }
                }
            }

            //Create CSV
            $timestamp = now()->format('Ymd_His');
            $csvFileName = 'user_alert_report_' . $timestamp . '.csv';
            $csvPath = storage_path('app/' . $csvFileName);

            $handle = fopen($csvPath, 'w');

            $header = [
                'Username',
                'Assigned Location(s)',
                'Posting',
                'Unit',
                'District',
                'Login Time',
                'Logout Time',
                'Manned Time',
                'Total Alerts',
                'Total Actions',
                'Overall Action %'
            ];

            foreach ($violationTypes as $name) {
                $header[] = $name . ' Alerts';
                $header[] = $name . ' Actions';
            }

            fputcsv($handle, $header);

            foreach ($users as $user) {

                $stats = $userStats[$user->id];

                $overallPercent = $stats['totalAlerts'] > 0
                    ? round(($stats['totalActions'] / $stats['totalAlerts']) * 100, 2)
                    : 0;

                $userLocationIds = is_array($user->location_ids)
                    ? $user->location_ids
                    : (json_decode($user->location_ids, true) ?: []);

                $assignedLocations = collect($userLocationIds)
                    ->map(fn($id) => $locations[$id] ?? null)
                    ->filter()
                    ->implode(', ');

                $mannedTime = ($user->last_login && $user->last_logout)
                    ? Carbon::parse($user->last_login)
                    ->diff(Carbon::parse($user->last_logout))
                    ->format('%H:%I:%S')
                    : 'N/A';

                $row = [
                    $user->full_name,
                    $assignedLocations,
                    $user->posting_id_name,
                    $user->unit_id_name,
                    $user->district_id_name,
                    $user->last_login,
                    $user->last_logout,
                    $mannedTime,
                    $stats['totalAlerts'],
                    $stats['totalActions'],
                    $overallPercent . '%'
                ];

                foreach ($violationTypeIds as $id) {
                    $row[] = $stats['counts'][$id] ?? 0;
                    $row[] = $stats['actionCounts'][$id] ?? 0;
                }

                fputcsv($handle, $row);
            }

            fclose($handle);

            if (!file_exists($csvPath) || filesize($csvPath) == 0) {
                return response()->json([
                    'error' => 'CSV file not created'
                ], 500);
            }

            $zipFileName = "user_alert_report_{$timestamp}.zip";
            $zipPath = storage_path("app/{$zipFileName}");

            $zip = new \ZipArchive();

            if ($zip->open($zipPath, \ZipArchive::CREATE | \ZipArchive::OVERWRITE) !== true) {
                return response()->json([
                    'error' => 'Unable to create zip file'
                ], 500);
            }

            $zip->addFile($csvPath, $csvFileName);
            $zip->close();

            // Delete CSV
            unlink($csvPath);

            // Clear output buffer completely
            while (ob_get_level()) {
                ob_end_clean();
            }

            // IMPORTANT: Use file() not stream
            return response()->file($zipPath, [
                'Content-Type' => 'application/zip',
                'Content-Disposition' => 'attachment; filename="' . $zipFileName . '"',
            ])->deleteFileAfterSend(true);
        } catch (Throwable $e) {

            Log::error("Download failed", [
                'message' => $e->getMessage(),
                'line' => $e->getLine()
            ]);

            return response()->json(['error' => 'Download failed'], 500);
        }
    }


    public function applyListFilter(&$query, &$filters): void
    {
        if (!empty($filters['user_id'])) {
            $query->whereIn('id', (array)$filters['user_id']);
        }

        if (!empty($filters['location_id'])) {
            $locationIds = array_map('intval', (array)$filters['location_id']);
            $query->where(function ($q) use ($locationIds) {
                foreach ($locationIds as $locId) {
                    $q->orWhere('location_ids', 'LIKE', '%"' . $locId . '"%')
                        ->orWhere('location_ids', 'LIKE', '%[' . $locId . ',%')
                        ->orWhere('location_ids', 'LIKE', '%,' . $locId . ',%')
                        ->orWhere('location_ids', 'LIKE', '%,' . $locId . ']%');
                }
            });
        }

        if (!empty($filters['posting_id'])) {
            $query->whereIn('posting_id', (array)$filters['posting_id']);
        }

        if (!empty($filters['unit_id'])) {
            $query->whereIn('unit_id', (array)$filters['unit_id']);
        }

        if (!empty($filters['district_id'])) {
            $query->whereIn('district_id', (array)$filters['district_id']);
        }
    }
}
