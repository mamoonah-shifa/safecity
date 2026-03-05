<?php

namespace App\Http\Controllers\Api\Admin;

use App\Enums\CategoryType;
use App\Helpers\CommonHelper;
use App\Http\Controllers\Api\BaseController;
use App\Models\LookupViolationType;
use Illuminate\Validation\Rule;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * Class LookupViolationTypeController
 *
 * @package App\Http\Controllers\Api\Admin
 */
class LookupViolationTypeController extends BaseController
{
    static $requestParamForCreate = [
        'name',
        'fines_amount',
        'fines_act',
        'violation_category_id',
        'color_code',
        'is_dashboard_preview'
    ];

    static $requestParamForUpdate = [
        'id',
        'name',
        'fines_amount',
        'fines_act',
        'violation_category_id',
        'color_code',
        'is_dashboard_preview'
    ];

    static $validationMessagesForCreate = [
        'name.required' => 'The violation type name is required.',
        'name.unique' => 'This violation type already exists.'
    ];

    static $validationMessagesForUpdate = [
        'id.required' => 'ID is required for update.',
        'name.required' => 'The violation type name is required.',
        'name.unique' => 'This violation type already exists.',
    ];

    public function __construct()
    {
        parent::__construct(LookupViolationType::class);
    }

    public function getValidationRulesForCreate(&$reqParams)
    {
        return [
            'name' => ['required', 'string'],
            'fines_amount' => ['nullable', 'numeric'],
            'fines_act' => ['nullable', 'string'],
            'violation_category_id' => ['required', 'exists:lookup_violation_categories,id']
        ];
    }


    public function getValidationRulesForUpdate(&$reqParams)
    {
        return [
            'id' => ['required', 'exists:lookup_violation_types,id'],
            'name' => ['required', 'string'],
            'fines_amount' => ['nullable', 'numeric'],
            'fines_act' => ['nullable', 'string'],
            'violation_category_id' => ['required', 'exists:lookup_violation_categories,id']
        ];
    }


    public function applyBeforeCreate(&$reqParams, &$model, &$validation): void
    {
        if (isset($reqParams['violation_category_id'])) {
            $category = \App\Models\LookupViolationCategory::find($reqParams['violation_category_id']);
            $reqParams['violation_category_id_name'] = $category?->name;
        }
    }

    public function applyBeforeUpdate(&$reqParams, &$model, &$validation): void
    {
        if (isset($reqParams['violation_category_id'])) {
            $category = \App\Models\LookupViolationCategory::find($reqParams['violation_category_id']);
            $reqParams['violation_category_id_name'] = $category?->name;
        }
    }


    /**
     * create object
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Request $request)
    {
        try {

            $reqParams = CommonHelper::filterEmptyValues($request->json()->all());
            $reqParams = Arr::only($reqParams, $this->getRequestParamForCreate());

            $validator = $this->applyValidationForCreate($reqParams);
            if ($validator->fails()) {
                return $this->sendBadRequest($validator->errors());
            }

            $this->applyBeforeCreate($reqParams, $model, $validator);
            $model = $this->modelClass::create($reqParams);
            $this->applyAfterCreate($reqParams, $model, $validator);
            // send response
            $response = [];
            $response[self::getModelClassSnakeCase($model)] = $model;

            return $this->sendOk($response);
        } catch (Throwable $e) {
            Log::error($e);
            return $this->sendInternalServerError($e);
        }
    }

    public function getViolationAssignment(Request $request)
    {
        try {
            $page = 1;
            $page_size = 500;
            $filters = [];
            $select = ['*'];
            $sort_by = [['field' => 'id', 'order' => 'desc']];

            extract(CommonHelper::filterEmptyValues($request->all()));

            Log::debug('getViolationAssignment: Filters after cleanup', [
                'filters' => $filters,
            ]);

            $fetchTypes = (array) data_get($filters, 'fetch_violation_type', []);
            $fetchTypeToCategoryTypeMap = [
                1 => CategoryType::ANPR,
                2 => CategoryType::FR,
            ];
            $categoryTypesToFetch = collect($fetchTypes)
                ->map(fn($type) => $fetchTypeToCategoryTypeMap[(int) $type] ?? null)
                ->filter()
                ->unique()
                ->values()
                ->toArray();

            Log::debug('Resolved category types', $categoryTypesToFetch);
            
            $query = LookupViolationType::query()
                ->where('is_dashboard_preview', true)
                ->whereHas('category', function ($q) use ($categoryTypesToFetch) {
                    $q->where('is_dashboard_preview', true);
                    if (!empty($categoryTypesToFetch)) {
                        $q->whereIn('category_type', $categoryTypesToFetch);
                    }
                })
                ->with([
                    'category' => function ($q) {
                        $q->where('is_dashboard_preview', true);
                    }
                ]);
            Log::info($query->toSql());

            Log::debug('getViolationAssignment: Base query initialized');
            Log::info('getViolationAssignment: Base query initialized', [
                'sql' => $query->toSql(),
                'bindings' => $query->getBindings(),
            ]);

            $this->applyListFilter($query, $filters);

            Log::debug('getViolationAssignment: Filters applied to query', [
                'sql' => $query->toSql(),
                'bindings' => $query->getBindings(),
            ]);

            $baseResponse = $this->buildQueryResponse(
                $query,
                $request,
                $select,
                $page,
                $page_size,
                $sort_by
            );

            Log::info('getViolationAssignment: Records fetched', [
                'count' => count($baseResponse['data'] ?? []),
            ]);

            $grouped = collect($baseResponse['data'])
                ->filter(fn($item) => $item['category'] !== null)
                ->groupBy('violation_category_id')
                ->map(function ($items, $categoryId) {

                    $firstItem = $items->first();
                    $category  = $firstItem['category'];

                    return [
                        'violation_category_id'   => $categoryId,
                        'violation_category_name' => $category['name'],
                        'is_dashboard_preview'    => $category['is_dashboard_preview'],
                        'category_type'           => $category['category_type'],
                        'subcategories' => $items->map(function ($item) {
                            return [
                                'id' => $item['id'],
                                'name' => $item['name'],
                                'is_dashboard_preview' => $item['is_dashboard_preview'] ?? true,
                            ];
                        })->values(),
                    ];
                })
                ->sortBy('violation_category_id')
                ->values();

            $baseResponse['data']  = $grouped;
            $baseResponse['total'] = $grouped->count();
            $baseResponse['to']    = $grouped->count();

            Log::info('getViolationAssignment: Response prepared successfully', [
                'category_count' => $grouped->count(),
            ]);

            return $this->sendOk($baseResponse);
        } catch (\Throwable $e) {

            Log::error('getViolationAssignment: Exception occurred', [
                'message' => $e->getMessage(),
                'file'    => $e->getFile(),
                'line'    => $e->getLine(),
            ]);

            return $this->sendInternalServerError($e);
        }
    }





    public function applyListFilter(Builder &$query, &$filters): void
    {
        $filterMap = [
            'name' => 'like',
            'fines_act' => 'like',
            'fines_amount' => '=',
            'lookup_subcategory_id' => 'violation_category_id',
        ];

        foreach ($filterMap as $field => $rule) {
            if (!isset($filters[$field]) || $filters[$field] === '') {
                continue;
            }

            if ($rule === 'like') {
                $query->where($field, 'LIKE', "%{$filters[$field]}%");
            } elseif ($rule === '=') {
                $query->where($field, $filters[$field]);
            } else {
                $query->where($rule, $filters[$field]);
            }
        }
    }
}
