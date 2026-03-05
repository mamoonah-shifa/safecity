<?php

namespace App\Http\Controllers\Api\Admin;

use App\Helpers\CommonHelper;
use App\Http\Controllers\Api\BaseController;
use App\Models\LookupViolationCategory;
use Illuminate\Validation\Rule;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * Class LookupViolationCategoryController
 *
 * @package App\Http\Controllers\Api\Admin
 */
class LookupViolationCategoryController extends BaseController
{
    static $requestParamForCreate = [
        'name',
        'is_active',
        'category_type',
        'is_dashboard_preview'
    ];

    static $requestParamForUpdate = [
        'id',
        'name',
        'category_type',
        'is_dashboard_preview',
        'is_active'
    ];

    static $validationMessagesForCreate = [
        'name.required' => 'The violation category name is required.',
        'name.unique' => 'This violation category already exists.'
    ];

    static $validationMessagesForUpdate = [
        'id.required' => 'ID is required for update.',
        'name.required' => 'The violation category name is required.',
        'name.unique' => 'This violation category already exists.'
    ];

    public function __construct()
    {
        parent::__construct(LookupViolationCategory::class);
    }

    public function getValidationRulesForCreate(&$reqParams)
    {
        return [
            'name' => ['required', Rule::unique('lookup_violation_categories', 'name')],
            'category_type' => ['nullable', 'in:ANPR,FR'],
            'is_active' => ['nullable', 'boolean']
        ];
    }

    public function getValidationRulesForUpdate(&$reqParams)
    {
        return [
            'id' => ['required', 'exists:lookup_violation_categories,id'],
            'category_type' => ['nullable', 'in:ANPR,FR'],
            'name' => [
                'required',
                Rule::unique('lookup_violation_categories', 'name')->ignore($reqParams['id'])
            ],
            'is_active' => ['nullable', 'boolean']
        ];
    }

    public function applyBeforeCreate(&$reqParams, &$model, &$validator): void
    {
        $maxOrder = $this->modelClass::max('order_by');
        $reqParams['order_by'] = $maxOrder ? $maxOrder + 1 : 1;
    }


    public function applyListFilter(Builder &$query, &$filters): void
    {
        $filterMap = [
            'name' => 'like',
            'category_type' => '=',
            'is_active' => '='
        ];

        foreach ($filterMap as $field => $rule) {

            if (!isset($filters[$field]) || $filters[$field] === '') {
                continue;
            }

            if ($rule === 'like') {
                $query->where($field, 'LIKE', "%{$filters[$field]}%");
            } else {
                $query->where($field, $filters[$field]);
            }
        }
    }
}
