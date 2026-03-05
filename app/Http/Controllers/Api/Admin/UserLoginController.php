<?php

namespace App\Http\Controllers\Api\Admin;

use App\Helpers\CommonHelper;
use App\Http\Controllers\Api\BaseController;
use App\Models\UserLogin;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Log;
use Throwable;

class UserLoginController extends BaseController
{
    public function __construct()
    {
        parent::__construct(UserLogin::class);
    }
    /**
     * store user list by store owner
     *
     * @return \Illuminate\Http\Response
     */
    public function list(Request $request)
    {
        try {
            $page = 1;
            $page_size = 500;
            $filters = [];

            $select = ['id'];
            $sort_by = [['field' => 'id', 'order' => 'desc']];

            extract(CommonHelper::filterEmptyValues($request->all()));

            if ($page_size < 0 || $page_size > BaseController::$MAX_PAGE_SIZE) {
                $page_size = BaseController::$MAX_PAGE_SIZE;
            }

            // build query
            $query = $this->modelClass::query();
            $this->applyListFilter($query, $filters);

            $response = $this->buildQueryResponse($query, $request, $select, $page, $page_size, $sort_by);
        } catch (Throwable $e) {
            Log::error($e);
            return $this->sendInternalServerError($e);
        }
        return $this->sendOk($response);
    }


    public function applyListFilter(&$query, &$filters): void
    {

        if (!empty($filters['user_id']) && is_array($filters['user_id'])) {
            $userIds = array_map('intval', $filters['user_id']);
            $query->whereIn('user_id', $userIds);
        }

        $from = null;
        $to = null;

        if (!empty($filters['start_from']) && !empty($filters['start_to'])) {
            $from = Carbon::parse($filters['start_from'])->startOfDay();
            $to = Carbon::parse($filters['start_to'])->endOfDay();
        } elseif (!empty($filters['start_from'])) {
            $from = Carbon::parse($filters['start_from'])->startOfDay();
        } elseif (!empty($filters['start_to'])) {
            $to = Carbon::parse($filters['start_to'])->endOfDay();
        }

        if ($from && $to) {
            $query->whereBetween('login_dt', [$from, $to]);
        } elseif ($from) {
            $query->where('login_dt', '>=', $from);
        } elseif ($to) {
            $query->where('login_dt', '<=', $to);
        } else {
            $query->whereBetween('login_dt', [
                Carbon::today()->startOfDay(),
                Carbon::today()->endOfDay(),
            ]);
        }

        /* if (!empty($filters['start_from'])) {
            $from = Carbon::parse($filters['start_from'])->startOfDay();
            $to = Carbon::parse($filters['start_to'])->endOfDay();
        }

        $from ??= Arr::get($filters, 'start_from')
            ? Carbon::parse($filters['start_from'])->startOfDay()
            : (Arr::get($filters, 'start_from')
                ? Carbon::parse($filters['start_from'])->startOfDay()
                : (Arr::get($filters, 'start_from')
                    ? Carbon::parse($filters['start_from'])->startOfDay()
                    : null
                )
            );

        $to ??= Arr::get($filters, 'start_to')
            ? Carbon::parse($filters['start_to'])->endOfDay()
            : (Arr::get($filters, 'start_to')
                ? Carbon::parse($filters['start_to'])->endOfDay()
                : (Arr::get($filters, 'start_to')
                    ? Carbon::parse($filters['start_to'])->endOfDay()
                    : null
                )
            );

        if ($from && $to) {
            $query->whereBetween('created_at', [$from, $to]);
        } elseif ($from) {
            $query->where('created_at', '>=', $from);
        } elseif ($to) {
            $query->where('created_at', '<=', $to);
        } else {
            $query->whereBetween('created_at', [
                Carbon::today()->startOfDay(),
                Carbon::today()->endOfDay(),
            ]);
        } */
    }
}
