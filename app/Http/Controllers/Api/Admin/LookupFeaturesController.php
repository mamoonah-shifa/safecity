<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Api\BaseController;
use App\Models\Feature;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Validation\Rule;

class LookupFeaturesController extends BaseController
{
    static $requestParamForCreate = [
        'name',
    ];
    static $requestParamForUpdate = [
        'id',
        'name',
    ];

    static $validationMessagesForCreate = [
        'name.required' => 'Feature name is required.',
    ];

    static $validationMessagesForUpdate = [
        'id.required' => 'Id is required.',
        'name.required' => 'Feature name is required.',
    ];
    public function __construct()
    {
        parent::__construct(Feature::class);
    }
    public function getValidationRulesForCreate(&$reqParams)
    {
        return [
            'name' => ['required', Rule::unique('features', 'name')],

        ];
    }

    public function getValidationRulesForUpdate(&$reqParams)
    {
        return [
            'name' => ['required', Rule::unique('features', 'name')->ignore($reqParams['id'], 'id')],

        ];
    }
    public function applyListFilter(Builder &$query, &$filters): void
    {
        $filterMap = [
            'name' => 'like',
        ];

        foreach ($filterMap as $field => $operator) {
            if (!isset($filters[$field]) || $filters[$field] === '') {
                continue;
            }

            if ($operator === 'like') {
                $query->where($field, 'LIKE', "%{$filters[$field]}%");
            } else {
                $query->where($field, $operator, $filters[$field]);
            }
        }

        if (!empty($filters['status']) && $filters['status'] !== 'all') {
            $query->where('status', $filters['status']);
        }
    }
}
