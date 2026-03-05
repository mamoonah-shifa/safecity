<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Api\BaseController;
use App\Models\RptUserSummaryDaily;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\Log;
use Throwable;

class RptUserSummaryDailyController extends BaseController
{
    public function __construct()
    {
        parent::__construct(RptUserSummaryDaily::class);
    }

    public function index(Request $request)
    {
        try {
            $per_page = 500;
            $sort_by = [['field' => 'year', 'order' => 'asc']];
            $select = ['*'];

            extract(\App\Helpers\CommonHelper::filterEmptyValues($request->all()));

            $query = $this->modelClass::query();

            foreach ($sort_by as $sort) {
                $query->orderBy($sort['field'], $sort['order']);
            }

            $query->selectRaw("
                year,
                SUM(total_violation_count) as total_violation_count,
                SUM(total_ack_count) as total_ack_count,
                SUM(total_action_count) as total_action_count,
                SUM(vt_count_1) as vt_count_1,
                SUM(vt_count_2) as vt_count_2,
                SUM(vt_count_3) as vt_count_3,
                SUM(vt_count_4) as vt_count_4,
                SUM(vt_count_5) as vt_count_5,
                SUM(vt_count_6) as vt_count_6,
                SUM(vt_count_7) as vt_count_7,
                SUM(vt_count_8) as vt_count_8,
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
                SUM(vt_ac_1) as vt_ac_1,
                SUM(vt_ac_2) as vt_ac_2,
                SUM(vt_ac_3) as vt_ac_3,
                SUM(vt_ac_4) as vt_ac_4,
                SUM(vt_ac_5) as vt_ac_5,
                SUM(vt_ac_6) as vt_ac_6,
                SUM(vt_ac_7) as vt_ac_7,
                SUM(vt_ac_8) as vt_ac_8,
                SUM(vt_ac_9) as vt_ac_9,
                SUM(vt_ac_10) as vt_ac_10,
                SUM(vt_ac_11) as vt_ac_11,
                SUM(vt_ac_12) as vt_ac_12,
                SUM(vt_ac_13) as vt_ac_13,
                SUM(vt_ac_14) as vt_ac_14,
                SUM(vt_ac_15) as vt_ac_15,
                SUM(vt_ac_16) as vt_ac_16,
                SUM(vt_ac_17) as vt_ac_17,
                SUM(vt_ac_18) as vt_ac_18,
                SUM(vt_ac_19) as vt_ac_19,
                SUM(vt_ac_20) as vt_ac_20,
                SUM(vt_ac_21) as vt_ac_21,
                SUM(vt_ac_22) as vt_ac_22,
                SUM(vt_ac_23) as vt_ac_23,
                SUM(vt_ac_24) as vt_ac_24,
                SUM(vt_ac_25) as vt_ac_25,
                SUM(vt_ac_26) as vt_ac_26,
                SUM(vt_ac_27) as vt_ac_27,
                SUM(vt_ac_28) as vt_ac_28,
                SUM(vt_ac_29) as vt_ac_29,
                SUM(vt_ac_30) as vt_ac_30,
                SUM(vt_ac_31) as vt_ac_31,
                SUM(vt_ac_32) as vt_ac_32,
                SUM(vt_ac_33) as vt_ac_33,
                SUM(vt_ac_34) as vt_ac_34,
                SUM(vt_ac_35) as vt_ac_35,
                SUM(vt_ac_36) as vt_ac_36,
                SUM(vt_ac_37) as vt_ac_37,
                SUM(vt_ac_38) as vt_ac_38,
                SUM(vt_ac_39) as vt_ac_39,
                SUM(vt_ac_40) as vt_ac_40,
                SUM(vt_ac_41) as vt_ac_41,
                SUM(vt_ac_42) as vt_ac_42,
                SUM(vt_ac_43) as vt_ac_43,
                SUM(vt_ac_44) as vt_ac_44,
                SUM(vt_ac_45) as vt_ac_45,
                SUM(vt_ac_46) as vt_ac_46,
                SUM(vt_ac_47) as vt_ac_47,
                SUM(vt_ac_48) as vt_ac_48,
                SUM(vt_ac_49) as vt_ac_49,
                SUM(vt_ac_50) as vt_ac_50,
                SUM(vt_ack_count_1) as vt_ack_count_1,
                SUM(vt_ack_count_2) as vt_ack_count_2,
                SUM(vt_ack_count_3) as vt_ack_count_3,
                SUM(vt_ack_count_4) as vt_ack_count_4,
                SUM(vt_ack_count_5) as vt_ack_count_5,
                SUM(vt_ack_count_6) as vt_ack_count_6,
                SUM(vt_ack_count_7) as vt_ack_count_7,
                SUM(vt_ack_count_8) as vt_ack_count_8,
                SUM(vt_ack_count_9) as vt_ack_count_9,
                SUM(vt_ack_count_10) as vt_ack_count_10,
                SUM(vt_ack_count_11) as vt_ack_count_11,
                SUM(vt_ack_count_12) as vt_ack_count_12,
                SUM(vt_ack_count_13) as vt_ack_count_13,
                SUM(vt_ack_count_14) as vt_ack_count_14,
                SUM(vt_ack_count_15) as vt_ack_count_15,
                SUM(vt_ack_count_16) as vt_ack_count_16,
                SUM(vt_ack_count_17) as vt_ack_count_17,
                SUM(vt_ack_count_18) as vt_ack_count_18,
                SUM(vt_ack_count_19) as vt_ack_count_19,
                SUM(vt_ack_count_20) as vt_ack_count_20,
                SUM(vt_ack_count_21) as vt_ack_count_21,
                SUM(vt_ack_count_22) as vt_ack_count_22,
                SUM(vt_ack_count_23) as vt_ack_count_23,
                SUM(vt_ack_count_24) as vt_ack_count_24,
                SUM(vt_ack_count_25) as vt_ack_count_25,
                SUM(vt_ack_count_26) as vt_ack_count_26,
                SUM(vt_ack_count_27) as vt_ack_count_27,
                SUM(vt_ack_count_28) as vt_ack_count_28,
                SUM(vt_ack_count_29) as vt_ack_count_29,
                SUM(vt_ack_count_30) as vt_ack_count_30,
                SUM(vt_ack_count_31) as vt_ack_count_31,
                SUM(vt_ack_count_32) as vt_ack_count_32,
                SUM(vt_ack_count_33) as vt_ack_count_33,
                SUM(vt_ack_count_34) as vt_ack_count_34,
                SUM(vt_ack_count_35) as vt_ack_count_35,
                SUM(vt_ack_count_36) as vt_ack_count_36,
                SUM(vt_ack_count_37) as vt_ack_count_37,
                SUM(vt_ack_count_38) as vt_ack_count_38,
                SUM(vt_ack_count_39) as vt_ack_count_39,
                SUM(vt_ack_count_40) as vt_ack_count_40,
                SUM(vt_ack_count_41) as vt_ack_count_41,
                SUM(vt_ack_count_42) as vt_ack_count_42,
                SUM(vt_ack_count_43) as vt_ack_count_43,
                SUM(vt_ack_count_44) as vt_ack_count_44,
                SUM(vt_ack_count_45) as vt_ack_count_45,
                SUM(vt_ack_count_46) as vt_ack_count_46,
                SUM(vt_ack_count_47) as vt_ack_count_47,
                SUM(vt_ack_count_48) as vt_ack_count_48,
                SUM(vt_ack_count_49) as vt_ack_count_49,
                SUM(vt_ack_count_50) as vt_ack_count_50
            ")->groupBy('year');


            $query = $this->applyWhere($request, $query);

            $response = collect(['request_param' => array_filter($request->all())])
                ->merge($query->paginate($per_page, $select));

            $response['sql'] = $query->toSql();

            return response()->json($response);
        } catch (ModelNotFoundException $e) {
            return $this->sendBadRequest(['error' => 'Record not found']);
        }
    }

    public function allUserReportData(Request $request)
    {
        try {
            $per_page = 500;
            $sort_by = [['field' => 'user_name', 'order' => 'asc']];
            $select = ['*'];

            extract(\App\Helpers\CommonHelper::filterEmptyValues($request->all()));

            $user = Auth::user();
            // Log::info('User Summary Daily Report Request by User: ' . $user->id . ' - ' . $user->name);
            $assignedUserIds = $user['id'] ?? [];
            // Log::info('Assigned User IDs for Report: ' . implode(', ', (array)$assignedUserIds));

            $query = $this->modelClass::query();
            foreach ($sort_by as $sort) {
                $query->orderBy($sort['field'], $sort['order']);
            }

            $query->where('user_id', $assignedUserIds);

            $query->selectRaw(
                'user_id, user_name,
                SUM(total_violation_count) as total_violation_count,
                SUM(total_ack_count) as total_ack_count,
                SUM(total_action_count) as total_action_count,
                SUM(vt_count_1) as vt_count_1,
                SUM(vt_count_2) as vt_count_2,
                SUM(vt_count_3) as vt_count_3,
                SUM(vt_count_4) as vt_count_4,
                SUM(vt_count_5) as vt_count_5,
                SUM(vt_count_6) as vt_count_6,
                SUM(vt_count_7) as vt_count_7,
                SUM(vt_count_8) as vt_count_8,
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
                SUM(vt_ac_1) as vt_ac_1,
                SUM(vt_ac_2) as vt_ac_2,
                SUM(vt_ac_3) as vt_ac_3,
                SUM(vt_ac_4) as vt_ac_4,
                SUM(vt_ac_5) as vt_ac_5,
                SUM(vt_ac_6) as vt_ac_6,
                SUM(vt_ac_7) as vt_ac_7,
                SUM(vt_ac_8) as vt_ac_8,
                SUM(vt_ac_9) as vt_ac_9,
                SUM(vt_ac_10) as vt_ac_10,
                SUM(vt_ac_11) as vt_ac_11,
                SUM(vt_ac_12) as vt_ac_12,
                SUM(vt_ac_13) as vt_ac_13,
                SUM(vt_ac_14) as vt_ac_14,
                SUM(vt_ac_15) as vt_ac_15,
                SUM(vt_ac_16) as vt_ac_16,
                SUM(vt_ac_17) as vt_ac_17,
                SUM(vt_ac_18) as vt_ac_18,
                SUM(vt_ac_19) as vt_ac_19,
                SUM(vt_ac_20) as vt_ac_20,
                SUM(vt_ac_21) as vt_ac_21,
                SUM(vt_ac_22) as vt_ac_22,
                SUM(vt_ac_23) as vt_ac_23,
                SUM(vt_ac_24) as vt_ac_24,
                SUM(vt_ac_25) as vt_ac_25,
                SUM(vt_ac_26) as vt_ac_26,
                SUM(vt_ac_27) as vt_ac_27,
                SUM(vt_ac_28) as vt_ac_28,
                SUM(vt_ac_29) as vt_ac_29,
                SUM(vt_ac_30) as vt_ac_30,
                SUM(vt_ac_31) as vt_ac_31,
                SUM(vt_ac_32) as vt_ac_32,
                SUM(vt_ac_33) as vt_ac_33,
                SUM(vt_ac_34) as vt_ac_34,
                SUM(vt_ac_35) as vt_ac_35,
                SUM(vt_ac_36) as vt_ac_36,
                SUM(vt_ac_37) as vt_ac_37,
                SUM(vt_ac_38) as vt_ac_38,
                SUM(vt_ac_39) as vt_ac_39,
                SUM(vt_ac_40) as vt_ac_40,
                SUM(vt_ac_41) as vt_ac_41,
                SUM(vt_ac_42) as vt_ac_42,
                SUM(vt_ac_43) as vt_ac_43,
                SUM(vt_ac_44) as vt_ac_44,
                SUM(vt_ac_45) as vt_ac_45,
                SUM(vt_ac_46) as vt_ac_46,
                SUM(vt_ac_47) as vt_ac_47,
                SUM(vt_ac_48) as vt_ac_48,
                SUM(vt_ac_49) as vt_ac_49,
                SUM(vt_ac_50) as vt_ac_50,
                SUM(vt_ack_count_1) as vt_ack_count_1,
                SUM(vt_ack_count_2) as vt_ack_count_2,
                SUM(vt_ack_count_3) as vt_ack_count_3,
                SUM(vt_ack_count_4) as vt_ack_count_4,
                SUM(vt_ack_count_5) as vt_ack_count_5,
                SUM(vt_ack_count_6) as vt_ack_count_6,
                SUM(vt_ack_count_7) as vt_ack_count_7,
                SUM(vt_ack_count_8) as vt_ack_count_8,
                SUM(vt_ack_count_9) as vt_ack_count_9,
                SUM(vt_ack_count_10) as vt_ack_count_10,
                SUM(vt_ack_count_11) as vt_ack_count_11,
                SUM(vt_ack_count_12) as vt_ack_count_12,
                SUM(vt_ack_count_13) as vt_ack_count_13,
                SUM(vt_ack_count_14) as vt_ack_count_14,
                SUM(vt_ack_count_15) as vt_ack_count_15,
                SUM(vt_ack_count_16) as vt_ack_count_16,
                SUM(vt_ack_count_17) as vt_ack_count_17,
                SUM(vt_ack_count_18) as vt_ack_count_18,
                SUM(vt_ack_count_19) as vt_ack_count_19,
                SUM(vt_ack_count_20) as vt_ack_count_20,
                SUM(vt_ack_count_21) as vt_ack_count_21,
                SUM(vt_ack_count_22) as vt_ack_count_22,
                SUM(vt_ack_count_23) as vt_ack_count_23,
                SUM(vt_ack_count_24) as vt_ack_count_24,
                SUM(vt_ack_count_25) as vt_ack_count_25,
                SUM(vt_ack_count_26) as vt_ack_count_26,
                SUM(vt_ack_count_27) as vt_ack_count_27,
                SUM(vt_ack_count_28) as vt_ack_count_28,
                SUM(vt_ack_count_29) as vt_ack_count_29,
                SUM(vt_ack_count_30) as vt_ack_count_30,
                SUM(vt_ack_count_31) as vt_ack_count_31,
                SUM(vt_ack_count_32) as vt_ack_count_32,
                SUM(vt_ack_count_33) as vt_ack_count_33,
                SUM(vt_ack_count_34) as vt_ack_count_34,
                SUM(vt_ack_count_35) as vt_ack_count_35,
                SUM(vt_ack_count_36) as vt_ack_count_36,
                SUM(vt_ack_count_37) as vt_ack_count_37,
                SUM(vt_ack_count_38) as vt_ack_count_38,
                SUM(vt_ack_count_39) as vt_ack_count_39,
                SUM(vt_ack_count_40) as vt_ack_count_40,
                SUM(vt_ack_count_41) as vt_ack_count_41,
                SUM(vt_ack_count_42) as vt_ack_count_42,
                SUM(vt_ack_count_43) as vt_ack_count_43,
                SUM(vt_ack_count_44) as vt_ack_count_44,
                SUM(vt_ack_count_45) as vt_ack_count_45,
                SUM(vt_ack_count_46) as vt_ack_count_46,
                SUM(vt_ack_count_47) as vt_ack_count_47,
                SUM(vt_ack_count_48) as vt_ack_count_48,
                SUM(vt_ack_count_49) as vt_ack_count_49,
                SUM(vt_ack_count_50) as vt_ack_count_50
            '
            )
                ->groupBy('user_id', 'user_name');

            $query = $this->applyWhere($request, $query);

            $response = collect(['request_param' => array_filter($request->all())])
                ->merge($query->paginate($per_page, $select));

            $response['sql'] = $query->toSql();

            return response()->json($response);
        } catch (ModelNotFoundException $e) {
            return $this->sendBadRequest(['error' => 'Record not found']);
        }
    }

    public function byUserDayWiseSummery(Request $request)
    {
        try {
            $per_page = 500;
            $sort_by = [['field' => 'day', 'order' => 'asc']];
            $select = ['*'];

            extract(\App\Helpers\CommonHelper::filterEmptyValues($request->all()));

            $query = $this->modelClass::query();
            foreach ($sort_by as $sort) {
                $query->orderBy($sort['field'], $sort['order']);
            }

            $query->selectRaw("
                day,
                SUM(total_violation_count) as total_violation_count,
                SUM(total_ack_count) as total_ack_count,
                SUM(total_action_count) as total_action_count,
                SUM(vt_count_1) as vt_count_1,
                SUM(vt_count_2) as vt_count_2,
                SUM(vt_count_3) as vt_count_3,
                SUM(vt_count_4) as vt_count_4,
                SUM(vt_count_5) as vt_count_5,
                SUM(vt_count_6) as vt_count_6,
                SUM(vt_count_7) as vt_count_7,
                SUM(vt_count_8) as vt_count_8,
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
                SUM(vt_ac_1) as vt_ac_1,
                SUM(vt_ac_2) as vt_ac_2,
                SUM(vt_ac_3) as vt_ac_3,
                SUM(vt_ac_4) as vt_ac_4,
                SUM(vt_ac_5) as vt_ac_5,
                SUM(vt_ac_6) as vt_ac_6,
                SUM(vt_ac_7) as vt_ac_7,
                SUM(vt_ac_8) as vt_ac_8,
                SUM(vt_ac_9) as vt_ac_9,
                SUM(vt_ac_10) as vt_ac_10,
                SUM(vt_ac_11) as vt_ac_11,
                SUM(vt_ac_12) as vt_ac_12,
                SUM(vt_ac_13) as vt_ac_13,
                SUM(vt_ac_14) as vt_ac_14,
                SUM(vt_ac_15) as vt_ac_15,
                SUM(vt_ac_16) as vt_ac_16,
                SUM(vt_ac_17) as vt_ac_17,
                SUM(vt_ac_18) as vt_ac_18,
                SUM(vt_ac_19) as vt_ac_19,
                SUM(vt_ac_20) as vt_ac_20,
                SUM(vt_ac_21) as vt_ac_21,
                SUM(vt_ac_22) as vt_ac_22,
                SUM(vt_ac_23) as vt_ac_23,
                SUM(vt_ac_24) as vt_ac_24,
                SUM(vt_ac_25) as vt_ac_25,
                SUM(vt_ac_26) as vt_ac_26,
                SUM(vt_ac_27) as vt_ac_27,
                SUM(vt_ac_28) as vt_ac_28,
                SUM(vt_ac_29) as vt_ac_29,
                SUM(vt_ac_30) as vt_ac_30,
                SUM(vt_ac_31) as vt_ac_31,
                SUM(vt_ac_32) as vt_ac_32,
                SUM(vt_ac_33) as vt_ac_33,
                SUM(vt_ac_34) as vt_ac_34,
                SUM(vt_ac_35) as vt_ac_35,
                SUM(vt_ac_36) as vt_ac_36,
                SUM(vt_ac_37) as vt_ac_37,
                SUM(vt_ac_38) as vt_ac_38,
                SUM(vt_ac_39) as vt_ac_39,
                SUM(vt_ac_40) as vt_ac_40,
                SUM(vt_ac_41) as vt_ac_41,
                SUM(vt_ac_42) as vt_ac_42,
                SUM(vt_ac_43) as vt_ac_43,
                SUM(vt_ac_44) as vt_ac_44,
                SUM(vt_ac_45) as vt_ac_45,
                SUM(vt_ac_46) as vt_ac_46,
                SUM(vt_ac_47) as vt_ac_47,
                SUM(vt_ac_48) as vt_ac_48,
                SUM(vt_ac_49) as vt_ac_49,
                SUM(vt_ac_50) as vt_ac_50,
                SUM(vt_ack_count_1) as vt_ack_count_1,
                SUM(vt_ack_count_2) as vt_ack_count_2,
                SUM(vt_ack_count_3) as vt_ack_count_3,
                SUM(vt_ack_count_4) as vt_ack_count_4,
                SUM(vt_ack_count_5) as vt_ack_count_5,
                SUM(vt_ack_count_6) as vt_ack_count_6,
                SUM(vt_ack_count_7) as vt_ack_count_7,
                SUM(vt_ack_count_8) as vt_ack_count_8,
                SUM(vt_ack_count_9) as vt_ack_count_9,
                SUM(vt_ack_count_10) as vt_ack_count_10,
                SUM(vt_ack_count_11) as vt_ack_count_11,
                SUM(vt_ack_count_12) as vt_ack_count_12,
                SUM(vt_ack_count_13) as vt_ack_count_13,
                SUM(vt_ack_count_14) as vt_ack_count_14,
                SUM(vt_ack_count_15) as vt_ack_count_15,
                SUM(vt_ack_count_16) as vt_ack_count_16,
                SUM(vt_ack_count_17) as vt_ack_count_17,
                SUM(vt_ack_count_18) as vt_ack_count_18,
                SUM(vt_ack_count_19) as vt_ack_count_19,
                SUM(vt_ack_count_20) as vt_ack_count_20,
                SUM(vt_ack_count_21) as vt_ack_count_21,
                SUM(vt_ack_count_22) as vt_ack_count_22,
                SUM(vt_ack_count_23) as vt_ack_count_23,
                SUM(vt_ack_count_24) as vt_ack_count_24,
                SUM(vt_ack_count_25) as vt_ack_count_25,
                SUM(vt_ack_count_26) as vt_ack_count_26,
                SUM(vt_ack_count_27) as vt_ack_count_27,
                SUM(vt_ack_count_28) as vt_ack_count_28,
                SUM(vt_ack_count_29) as vt_ack_count_29,
                SUM(vt_ack_count_30) as vt_ack_count_30,
                SUM(vt_ack_count_31) as vt_ack_count_31,
                SUM(vt_ack_count_32) as vt_ack_count_32,
                SUM(vt_ack_count_33) as vt_ack_count_33,
                SUM(vt_ack_count_34) as vt_ack_count_34,
                SUM(vt_ack_count_35) as vt_ack_count_35,
                SUM(vt_ack_count_36) as vt_ack_count_36,
                SUM(vt_ack_count_37) as vt_ack_count_37,
                SUM(vt_ack_count_38) as vt_ack_count_38,
                SUM(vt_ack_count_39) as vt_ack_count_39,
                SUM(vt_ack_count_40) as vt_ack_count_40,
                SUM(vt_ack_count_41) as vt_ack_count_41,
                SUM(vt_ack_count_42) as vt_ack_count_42,
                SUM(vt_ack_count_43) as vt_ack_count_43,
                SUM(vt_ack_count_44) as vt_ack_count_44,
                SUM(vt_ack_count_45) as vt_ack_count_45,
                SUM(vt_ack_count_46) as vt_ack_count_46,
                SUM(vt_ack_count_47) as vt_ack_count_47,
                SUM(vt_ack_count_48) as vt_ack_count_48,
                SUM(vt_ack_count_49) as vt_ack_count_49,
                SUM(vt_ack_count_50) as vt_ack_count_50
            ")
                ->groupBy('day');

            $query = $this->applyWhere($request, $query);


            $response = collect(['request_param' => array_filter($request->all())])
                ->merge($query->paginate($per_page, $select));

            $response['sql'] = $query->toSql();

            return response()->json($response);
        } catch (ModelNotFoundException $e) {
            return $this->sendBadRequest(['error' => 'Record not found']);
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

            // filter by user_id
            if ($request->has('filters.user_id')) {
                $query = $query->where('user_id', $request->input('filters.user_id'));
            }

            // filter by date
            if ($request->has('filters.date')) {
                $query = $query->where('date', $request->input('filters.date'));
            }
        }
        return $query;
    }
}
