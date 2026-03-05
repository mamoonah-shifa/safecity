<?php

namespace App\Http\Controllers\Api\Admin;

use App\Helpers\CommonHelper;
use App\Http\Controllers\Api\BaseController;
use App\Models\UserViolationNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Throwable;

class UserViolationNotificationController extends BaseController
{
    public function __construct()
    {
        parent::__construct(UserViolationNotification::class);
    }

    public function list(Request $request)
    {
        try {
            $page = 1;
            $page_size = 500;
            $filters = [];
            $select = ['*'];
            $sort_by = [['field' => 'notified_at', 'order' => 'desc']];
            extract(CommonHelper::filterEmptyValues($request->all()));
            if ($page_size < 0 || $page_size > BaseController::$MAX_PAGE_SIZE) {
                $page_size = BaseController::$MAX_PAGE_SIZE;
            }

            $query = $this->modelClass::with([
                'violation' => function ($q) {
                    $q->with([
                        'violations.category',
                        'missedLocationAlert',
                        'actions'
                    ]);
                }
            ]);
            $this->applyListFilter($query, $filters);

            $cacheKey = $this->generateSummaryCacheKey($filters, $request);

            $vtSummary = Cache::remember($cacheKey, 300, function () use ($query) {
                $fullQuery = clone $query;
                $allRecords = $fullQuery->get();
                return $this->buildViolationTypeCounts(collect($allRecords));
            });

            $response = $this->buildQueryResponse(
                $query,
                $request,
                $select,
                $page,
                $page_size,
                $sort_by
            );

            $response['vt_summary'] = $vtSummary;
        } catch (Throwable $e) {
            Log::error($e);
            return $this->sendInternalServerError($e);
        }
        return $this->sendOk($response);
    }

    private function generateSummaryCacheKey($filters, $request): string
    {
        $filterData = array_filter($filters, function ($value) {
            return !empty($value);
        });
        $keyParts = [
            'vt_summary',
            md5(serialize($filterData)),
            $request->get('from_date', ''),
            $request->get('to_date', ''),
            $request->get('user_id', ''),
            $request->get('violation_id', ''),
            $request->get('acknowledged', ''),
            $request->get('action_taken', ''),
            $request->get('search', ''),
        ];
        return implode('_', array_filter($keyParts));
    }

    public function applyListFilter(&$query, &$filters): void
    {
        Log::info('Applying filters: ' . json_encode($filters));

        if (!empty($filters['user_id'])) {
            $userIds = is_array($filters['user_id'])
                ? $filters['user_id']
                : [$filters['user_id']];
            $userIds = array_map('intval', $userIds);
            $query->whereIn('user_id', $userIds);
        }

        if (!empty($filters['violation_id'])) {
            $query->where('violation_id', $filters['violation_id']);
        }

        if (isset($filters['acknowledged'])) {
            if ($filters['acknowledged']) {
                $query->whereNotNull('acknowledged_at');
            } else {
                $query->whereNull('acknowledged_at');
            }
        }

        if (isset($filters['action_taken'])) {
            if ($filters['action_taken']) {
                $query->whereNotNull('action_taken_at');
            } else {
                $query->whereNull('action_taken_at');
            }
        }

        if (!empty($filters['anpr_snapped_dt_from'])) {
            $query->whereDate('notified_at', '>=', $filters['anpr_snapped_dt_from']);
        }
        if (!empty($filters['anpr_snapped_dt_to'])) {
            $query->whereDate('notified_at', '<=', $filters['anpr_snapped_dt_to']);
        }

        if (!empty($filters['search'])) {
            $query->where(function ($q) use ($filters) {
                $q->where('user_name', 'LIKE', '%' . $filters['search'] . '%')
                    ->orWhere('violation_id', 'LIKE', '%' . $filters['search'] . '%');
            });
        }
    }

    private function buildViolationTypeCounts($records)
    {
        $summary = [];

        foreach ($records as $notification) {

            $userId = $notification['user_id'] ?? null;
            if (!$userId) continue;

            if (!isset($summary[$userId])) {
                $summary[$userId] = [];
            }

            $violation = $notification['violation'] ?? null;
            if (!$violation || empty($violation['violation_ids'])) {
                continue;
            }

            $hasActionTaken = !empty($notification['action_taken_at']);

            foreach ($violation['violation_ids'] as $violationTypeId) {

                $countKey = 'vt_count_' . $violationTypeId;
                $summary[$userId][$countKey] =
                    ($summary[$userId][$countKey] ?? 0) + 1;

                if ($hasActionTaken) {
                    $actionKey = 'vt_va_count_' . $violationTypeId;
                    $summary[$userId][$actionKey] =
                        ($summary[$userId][$actionKey] ?? 0) + 1;
                }
            }
        }

        return $summary;
    }
}
