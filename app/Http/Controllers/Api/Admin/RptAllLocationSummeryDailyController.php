<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Api\BaseController;
use App\Models\RptAllLocationSummeryDaily;
use App\Helpers\CommonHelper;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Log;
use Throwable;

class RptAllLocationSummeryDailyController extends BaseController
{
    public function __construct()
    {
        parent::__construct(RptAllLocationSummeryDaily::class);
    }

    public function indexUserLocationWise(Request $request)
    {
        try {

            $per_page = 500;
            $sort_by = [['field' => 'year', 'order' => 'asc']];
            $per_page = $per_page > 500 ? 500 : $per_page;

            $requestData = \App\Helpers\CommonHelper::filterEmptyValues($request->all());
            extract($requestData);

            $user = Auth::user();

            $userLocationIds = [];

            if (!empty($user->location_ids)) {

                $userLocationIds = is_array($user->location_ids)
                    ? $user->location_ids
                    : json_decode($user->location_ids, true);
            }

            $query = DB::table('rpt_location_daily_summeries');

            if (!empty($userLocationIds)) {

                $query->whereIn('location_id', $userLocationIds);
            }

            foreach ($sort_by as $sort) {

                $query->orderBy($sort['field'], $sort['order']);
            }

            $query->selectRaw('
            SUM(vehicle_count) as vehicle_count,
                SUM(vehicle_ack_count) as vehicle_ack_count,
                SUM(vehicle_missed_count) as vehicle_missed_count,
                SUM(vt_count_1) as vt_count_1,
                SUM(vt_count_2) as vt_count_2,
                SUM(vt_count_3) as vt_count_3,
                SUM(vt_count_4) as vt_count_4,
                SUM(vt_count_5) as vt_count_5,
                SUM(vt_count_6) as vt_count_6,
                SUM(vt_count_7) as vt_count_7,
                SUM(vt_count_8) as vt_count_8,
                SUM(violation_critical) as violation_critical,
                SUM(violation_minor) as violation_minor,
                SUM(last_violation_critical) as last_violation_critical,
                SUM(last_violation_minor) as last_violation_minor,
                SUM(vt_count_9) as vt_count_9,
                SUM(vt_count_10) as vt_count_10,
                SUM(vt_count_11) as vt_count_11,
                SUM(vt_count_12) as vt_count_12,
                SUM(vt_count_13) as vt_count_13,
                SUM(vt_count_14) as vt_count_14,
                SUM(vt_count_15) as vt_count_15,
                SUM(vt_count_16) as vt_count_16,
                SUM(vt_count_17) as vt_count_17,
                SUM(vt_count_18) as vt_count_18,
                SUM(vt_count_19) as vt_count_19,
                SUM(vt_count_20) as vt_count_20,
                SUM(vt_count_21) as vt_count_21,
                SUM(vt_count_22) as vt_count_22,
                SUM(vt_count_23) as vt_count_23,
                SUM(vt_count_24) as vt_count_24,
                SUM(vt_count_25) as vt_count_25,
                SUM(vt_count_26) as vt_count_26,
                SUM(vt_count_27) as vt_count_27,
                SUM(vt_count_28) as vt_count_28,
                SUM(vt_count_29) as vt_count_29,
                SUM(vt_count_30) as vt_count_30,
                SUM(vt_count_31) as vt_count_31,
                SUM(vt_count_32) as vt_count_32,
                SUM(vt_count_33) as vt_count_33,
                SUM(vt_count_34) as vt_count_34,
                SUM(vt_count_35) as vt_count_35,
                SUM(vt_count_36) as vt_count_36,
                SUM(vt_count_37) as vt_count_37,
                SUM(vt_count_38) as vt_count_38,
                SUM(vt_count_39) as vt_count_39,
                SUM(vt_count_40) as vt_count_40,
                SUM(vt_count_41) as vt_count_41,
                SUM(vt_count_42) as vt_count_42,
                SUM(vt_count_44) as vt_count_44,
                SUM(vt_count_45) as vt_count_45,
                SUM(vt_count_46) as vt_count_46,
                SUM(vt_count_47) as vt_count_47,
                SUM(vt_count_48) as vt_count_48,
                SUM(vt_count_49) as vt_count_49,
                SUM(vt_count_50) as vt_count_50,
                SUM(vt_va_count_1) as vt_va_count_1,
                SUM(vt_va_count_2) as vt_va_count_2,
                SUM(vt_va_count_3) as vt_va_count_3,
                SUM(vt_va_count_4) as vt_va_count_4,
                SUM(vt_va_count_5) as vt_va_count_5,
                SUM(vt_va_count_6) as vt_va_count_6,
                SUM(vt_va_count_7) as vt_va_count_7,
                SUM(vt_va_count_8) as vt_va_count_8,
                SUM(vt_va_count_9) as vt_va_count_9,
                SUM(vt_va_count_10) as vt_va_count_10,
                SUM(vt_va_count_11) as vt_va_count_11,
                SUM(vt_va_count_12) as vt_va_count_12,
                SUM(vt_va_count_13) as vt_va_count_13,
                SUM(vt_va_count_14) as vt_va_count_14,
                SUM(vt_va_count_15) as vt_va_count_15,
                SUM(vt_va_count_16) as vt_va_count_16,
                SUM(vt_va_count_17) as vt_va_count_17,
                SUM(vt_va_count_18) as vt_va_count_18,
                SUM(vt_va_count_19) as vt_va_count_19,
                SUM(vt_va_count_20) as vt_va_count_20,
                SUM(vt_va_count_21) as vt_va_count_21,
                SUM(vt_va_count_22) as vt_va_count_22,
                SUM(vt_va_count_23) as vt_va_count_23,
                SUM(vt_va_count_24) as vt_va_count_24,
                SUM(vt_va_count_25) as vt_va_count_25,
                SUM(vt_va_count_26) as vt_va_count_26,
                SUM(vt_va_count_27) as vt_va_count_27,
                SUM(vt_va_count_28) as vt_va_count_28,
                SUM(vt_va_count_29) as vt_va_count_29,
                SUM(vt_va_count_30) as vt_va_count_30,
                SUM(vt_va_count_31) as vt_va_count_31,
                SUM(vt_va_count_32) as vt_va_count_32,
                SUM(vt_va_count_33) as vt_va_count_33,
                SUM(vt_va_count_34) as vt_va_count_34,
                SUM(vt_va_count_35) as vt_va_count_35,
                SUM(vt_va_count_36) as vt_va_count_36,
                SUM(vt_va_count_37) as vt_va_count_37,
                SUM(vt_va_count_38) as vt_va_count_38,
                SUM(vt_va_count_39) as vt_va_count_39,
                SUM(vt_va_count_40) as vt_va_count_40,
                SUM(vt_va_count_41) as vt_va_count_41,
                SUM(vt_va_count_42) as vt_va_count_42,
                SUM(vt_va_count_43) as vt_va_count_43,
                SUM(vt_va_count_44) as vt_va_count_44,
                SUM(vt_va_count_45) as vt_va_count_45,
                SUM(vt_va_count_46) as vt_va_count_46,
                SUM(vt_va_count_47) as vt_va_count_47,
                SUM(vt_va_count_48) as vt_va_count_48,
                SUM(vt_va_count_49) as vt_va_count_49,
                SUM(vt_va_count_50) as vt_va_count_50
        ')
                ->groupBy('year');

            // optional filters reuse
            $query = $this->applyWhere($request, $query);

            $response = collect([
                'request_param' => array_filter($request->all())
            ])->merge(
                $query->paginate($per_page)
            );

            $response['sql'] = $query->toSql();

            return response()->json($response);
        } catch (\Exception $e) {

            return response()->json([
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function index(Request $request)
    {
        try {
            $per_page = 500;
            $select = ['*'];
            $sort_by = [['field' => 'year', 'order' => 'asc']];
            $per_page = $per_page > 500 ? 500 : $per_page;

            $requestData = CommonHelper::filterEmptyValues($request->all());
            extract($requestData);

            $query = $this->modelClass::query();

            foreach ($sort_by as $sort) {
                $query->orderBy($sort['field'], $sort['order']);
            }

            $query->selectRaw('
                SUM(vehicle_count) as vehicle_count,
                SUM(vehicle_ack_count) as vehicle_ack_count,
                SUM(vehicle_missed_count) as vehicle_missed_count,
                SUM(vt_count_1) as vt_count_1,
                SUM(vt_count_2) as vt_count_2,
                SUM(vt_count_3) as vt_count_3,
                SUM(vt_count_4) as vt_count_4,
                SUM(vt_count_5) as vt_count_5,
                SUM(vt_count_6) as vt_count_6,
                SUM(vt_count_7) as vt_count_7,
                SUM(vt_count_8) as vt_count_8,
                SUM(violation_critical) as violation_critical,
                SUM(violation_minor) as violation_minor,
                SUM(last_violation_critical) as last_violation_critical,
                SUM(last_violation_minor) as last_violation_minor,
                SUM(vt_count_9) as vt_count_9,
                SUM(vt_count_10) as vt_count_10,
                SUM(vt_count_11) as vt_count_11,
                SUM(vt_count_12) as vt_count_12,
                SUM(vt_count_13) as vt_count_13,
                SUM(vt_count_14) as vt_count_14,
                SUM(vt_count_15) as vt_count_15,
                SUM(vt_count_16) as vt_count_16,
                SUM(vt_count_17) as vt_count_17,
                SUM(vt_count_18) as vt_count_18,
                SUM(vt_count_19) as vt_count_19,
                SUM(vt_count_20) as vt_count_20,
                SUM(vt_count_21) as vt_count_21,
                SUM(vt_count_22) as vt_count_22,
                SUM(vt_count_23) as vt_count_23,
                SUM(vt_count_24) as vt_count_24,
                SUM(vt_count_25) as vt_count_25,
                SUM(vt_count_26) as vt_count_26,
                SUM(vt_count_27) as vt_count_27,
                SUM(vt_count_28) as vt_count_28,
                SUM(vt_count_29) as vt_count_29,
                SUM(vt_count_30) as vt_count_30,
                SUM(vt_count_31) as vt_count_31,
                SUM(vt_count_32) as vt_count_32,
                SUM(vt_count_33) as vt_count_33,
                SUM(vt_count_34) as vt_count_34,
                SUM(vt_count_35) as vt_count_35,
                SUM(vt_count_36) as vt_count_36,
                SUM(vt_count_37) as vt_count_37,
                SUM(vt_count_38) as vt_count_38,
                SUM(vt_count_39) as vt_count_39,
                SUM(vt_count_40) as vt_count_40,
                SUM(vt_count_41) as vt_count_41,
                SUM(vt_count_42) as vt_count_42,
                SUM(vt_count_44) as vt_count_44,
                SUM(vt_count_45) as vt_count_45,
                SUM(vt_count_46) as vt_count_46,
                SUM(vt_count_47) as vt_count_47,
                SUM(vt_count_48) as vt_count_48,
                SUM(vt_count_49) as vt_count_49,
                SUM(vt_count_50) as vt_count_50,
                SUM(vt_va_count_1) as vt_va_count_1,
                SUM(vt_va_count_2) as vt_va_count_2,
                SUM(vt_va_count_3) as vt_va_count_3,
                SUM(vt_va_count_4) as vt_va_count_4,
                SUM(vt_va_count_5) as vt_va_count_5,
                SUM(vt_va_count_6) as vt_va_count_6,
                SUM(vt_va_count_7) as vt_va_count_7,
                SUM(vt_va_count_8) as vt_va_count_8,
                SUM(vt_va_count_9) as vt_va_count_9,
                SUM(vt_va_count_10) as vt_va_count_10,
                SUM(vt_va_count_11) as vt_va_count_11,
                SUM(vt_va_count_12) as vt_va_count_12,
                SUM(vt_va_count_13) as vt_va_count_13,
                SUM(vt_va_count_14) as vt_va_count_14,
                SUM(vt_va_count_15) as vt_va_count_15,
                SUM(vt_va_count_16) as vt_va_count_16,
                SUM(vt_va_count_17) as vt_va_count_17,
                SUM(vt_va_count_18) as vt_va_count_18,
                SUM(vt_va_count_19) as vt_va_count_19,
                SUM(vt_va_count_20) as vt_va_count_20,
                SUM(vt_va_count_21) as vt_va_count_21,
                SUM(vt_va_count_22) as vt_va_count_22,
                SUM(vt_va_count_23) as vt_va_count_23,
                SUM(vt_va_count_24) as vt_va_count_24,
                SUM(vt_va_count_25) as vt_va_count_25,
                SUM(vt_va_count_26) as vt_va_count_26,
                SUM(vt_va_count_27) as vt_va_count_27,
                SUM(vt_va_count_28) as vt_va_count_28,
                SUM(vt_va_count_29) as vt_va_count_29,
                SUM(vt_va_count_30) as vt_va_count_30,
                SUM(vt_va_count_31) as vt_va_count_31,
                SUM(vt_va_count_32) as vt_va_count_32,
                SUM(vt_va_count_33) as vt_va_count_33,
                SUM(vt_va_count_34) as vt_va_count_34,
                SUM(vt_va_count_35) as vt_va_count_35,
                SUM(vt_va_count_36) as vt_va_count_36,
                SUM(vt_va_count_37) as vt_va_count_37,
                SUM(vt_va_count_38) as vt_va_count_38,
                SUM(vt_va_count_39) as vt_va_count_39,
                SUM(vt_va_count_40) as vt_va_count_40,
                SUM(vt_va_count_41) as vt_va_count_41,
                SUM(vt_va_count_42) as vt_va_count_42,
                SUM(vt_va_count_43) as vt_va_count_43,
                SUM(vt_va_count_44) as vt_va_count_44,
                SUM(vt_va_count_45) as vt_va_count_45,
                SUM(vt_va_count_46) as vt_va_count_46,
                SUM(vt_va_count_47) as vt_va_count_47,
                SUM(vt_va_count_48) as vt_va_count_48,
                SUM(vt_va_count_49) as vt_va_count_49,
                SUM(vt_va_count_50) as vt_va_count_50
            ')->groupBy('year');

            $query = $this->applyWhere($request, $query);

            $response = collect(['request_param' => array_filter($request->all())])
                ->merge($query->paginate($per_page));

            $response['sql'] = $query->toSql();

            return response()->json($response);
        } catch (ModelNotFoundException $e) {
            return $this->errorNotFound();
        }
    }
    public function allLocationDayWiseSummery(Request $request)
    {
        try {
            $per_page = 500;
            $select = ['*'];
            $sort_by = [['field' => 'day', 'order' => 'asc']];
            $per_page = $per_page > 500 ? 500 : $per_page;

            $requestData = CommonHelper::filterEmptyValues($request->all());
            extract($requestData);

            $query = $this->modelClass::query();

            foreach ($sort_by as $sort) {
                $query->orderBy($sort['field'], $sort['order']);
            }

            $query->selectRaw('
                day,
                SUM(vehicle_count) as vehicle_count,
                SUM(vehicle_ack_count) as vehicle_ack_count,
                SUM(vehicle_missed_count) as vehicle_missed_count,
                SUM(vt_count_1) as vt_count_1,
                SUM(vt_count_2) as vt_count_2,
                SUM(vt_count_3) as vt_count_3,
                SUM(vt_count_4) as vt_count_4,
                SUM(vt_count_5) as vt_count_5,
                SUM(vt_count_6) as vt_count_6,
                SUM(vt_count_7) as vt_count_7,
                SUM(vt_count_8) as vt_count_8,
                SUM(violation_critical) as violation_critical,
                SUM(violation_minor) as violation_minor,
                SUM(last_violation_critical) as last_violation_critical,
                SUM(last_violation_minor) as last_violation_minor,
                SUM(vt_count_9) as vt_count_9,
                SUM(vt_count_10) as vt_count_10,
                SUM(vt_count_11) as vt_count_11,
                SUM(vt_count_12) as vt_count_12,
                SUM(vt_count_13) as vt_count_13,
                SUM(vt_count_14) as vt_count_14,
                SUM(vt_count_15) as vt_count_15,
                SUM(vt_count_16) as vt_count_16,
                SUM(vt_count_17) as vt_count_17,
                SUM(vt_count_18) as vt_count_18,
                SUM(vt_count_19) as vt_count_19,
                SUM(vt_count_20) as vt_count_20,
                SUM(vt_count_21) as vt_count_21,
                SUM(vt_count_22) as vt_count_22,
                SUM(vt_count_23) as vt_count_23,
                SUM(vt_count_24) as vt_count_24,
                SUM(vt_count_25) as vt_count_25,
                SUM(vt_count_26) as vt_count_26,
                SUM(vt_count_27) as vt_count_27,
                SUM(vt_count_28) as vt_count_28,
                SUM(vt_count_29) as vt_count_29,
                SUM(vt_count_30) as vt_count_30,
                SUM(vt_count_31) as vt_count_31,
                SUM(vt_count_32) as vt_count_32,
                SUM(vt_count_33) as vt_count_33,
                SUM(vt_count_34) as vt_count_34,
                SUM(vt_count_35) as vt_count_35,
                SUM(vt_count_36) as vt_count_36,
                SUM(vt_count_37) as vt_count_37,
                SUM(vt_count_38) as vt_count_38,
                SUM(vt_count_39) as vt_count_39,
                SUM(vt_count_40) as vt_count_40,
                SUM(vt_count_41) as vt_count_41,
                SUM(vt_count_42) as vt_count_42,
                SUM(vt_count_44) as vt_count_44,
                SUM(vt_count_45) as vt_count_45,
                SUM(vt_count_46) as vt_count_46,
                SUM(vt_count_47) as vt_count_47,
                SUM(vt_count_48) as vt_count_48,
                SUM(vt_count_49) as vt_count_49,
                SUM(vt_count_50) as vt_count_50,
                SUM(vt_va_count_1) as vt_va_count_1,
                SUM(vt_va_count_2) as vt_va_count_2,
                SUM(vt_va_count_3) as vt_va_count_3,
                SUM(vt_va_count_4) as vt_va_count_4,
                SUM(vt_va_count_5) as vt_va_count_5,
                SUM(vt_va_count_6) as vt_va_count_6,
                SUM(vt_va_count_7) as vt_va_count_7,
                SUM(vt_va_count_8) as vt_va_count_8,
                SUM(vt_va_count_9) as vt_va_count_9,
                SUM(vt_va_count_10) as vt_va_count_10,
                SUM(vt_va_count_11) as vt_va_count_11,
                SUM(vt_va_count_12) as vt_va_count_12,
                SUM(vt_va_count_13) as vt_va_count_13,
                SUM(vt_va_count_14) as vt_va_count_14,
                SUM(vt_va_count_15) as vt_va_count_15,
                SUM(vt_va_count_16) as vt_va_count_16,
                SUM(vt_va_count_17) as vt_va_count_17,
                SUM(vt_va_count_18) as vt_va_count_18,
                SUM(vt_va_count_19) as vt_va_count_19,
                SUM(vt_va_count_20) as vt_va_count_20,
                SUM(vt_va_count_21) as vt_va_count_21,
                SUM(vt_va_count_22) as vt_va_count_22,
                SUM(vt_va_count_23) as vt_va_count_23,
                SUM(vt_va_count_24) as vt_va_count_24,
                SUM(vt_va_count_25) as vt_va_count_25,
                SUM(vt_va_count_26) as vt_va_count_26,
                SUM(vt_va_count_27) as vt_va_count_27,
                SUM(vt_va_count_28) as vt_va_count_28,
                SUM(vt_va_count_29) as vt_va_count_29,
                SUM(vt_va_count_30) as vt_va_count_30,
                SUM(vt_va_count_31) as vt_va_count_31,
                SUM(vt_va_count_32) as vt_va_count_32,
                SUM(vt_va_count_33) as vt_va_count_33,
                SUM(vt_va_count_34) as vt_va_count_34,
                SUM(vt_va_count_35) as vt_va_count_35,
                SUM(vt_va_count_36) as vt_va_count_36,
                SUM(vt_va_count_37) as vt_va_count_37,
                SUM(vt_va_count_38) as vt_va_count_38,
                SUM(vt_va_count_39) as vt_va_count_39,
                SUM(vt_va_count_40) as vt_va_count_40,
                SUM(vt_va_count_41) as vt_va_count_41,
                SUM(vt_va_count_42) as vt_va_count_42,
                SUM(vt_va_count_43) as vt_va_count_43,
                SUM(vt_va_count_44) as vt_va_count_44,
                SUM(vt_va_count_45) as vt_va_count_45,
                SUM(vt_va_count_46) as vt_va_count_46,
                SUM(vt_va_count_47) as vt_va_count_47,
                SUM(vt_va_count_48) as vt_va_count_48,
                SUM(vt_va_count_49) as vt_va_count_49,
                SUM(vt_va_count_50) as vt_va_count_50
            ')->groupBy('day');

            $query = $this->applyWhere($request, $query);

            $response = collect(['request_param' => array_filter($request->all())])
                ->merge($query->paginate($per_page));

            return response()->json($response);
        } catch (ModelNotFoundException $e) {
            return $this->errorNotFound();
        }
    }
    function applyWhere(Request $request, &$query)
    {
        if ($request->has("filters")) {
            // filter by id
            if ($request->has('filters.id')) {
                $query = $query->where('id', $request->input('filters.id'));
            }

            // filter by date
            if ($request->has('filters.date_from') && $request->has('filters.date_to')) {
                try {
                    $fromDate = Carbon::createFromFormat('Y-m-d', $request->input('filters.date_from'));
                    $toDate = Carbon::createFromFormat('Y-m-d', $request->input('filters.date_to'));
                    $query = $query->whereBetween('date', [$fromDate->format("Y-m-d 00:00:00"), $toDate->format("Y-m-d 23:59:59")]);
                } catch (Throwable $e) {
                    Log::error($e);
                }
            }

            // filter by location_id
            if ($request->has('filters.location_id')) {
                $query = $query->where('location_id', $request->input('filters.location_id'));
            }

            // filter by date
            if ($request->has('filters.date')) {
                $query = $query->where('date', $request->input('filters.date'));
            }
        }
        return $query;
    }
}
