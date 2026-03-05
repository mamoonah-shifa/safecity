<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Api\BaseController;
use App\Models\LookupUnit;
use Illuminate\Validation\Rule;
use Illuminate\Database\Eloquent\Builder;

/**
 * Class LookupUnit
 *
 * @package namespace App\Http\Controllers\Api\Admin\LookupUnit
 */

class LookupUnitController extends BaseController
{
    static $requestParamForCreate = [
        'name',
        'is_active'
    ];
    static $requestParamForUpdate = [
        'id',
        'name',
        'is_active'
    ];

    static $validationMessagesForCreate = [
        'name.required' => 'Unit name is required.',
    ];

    static $validationMessagesForUpdate = [
        'id.required' => 'Id is required.',
        'name.required' => 'Unit name is required.',
    ];

    public function __construct()
    {
        parent::__construct(LookupUnit::class);
    }

    public function getValidationRulesForCreate(&$reqParams)
    {
        return [
            'name' => ['required', Rule::unique('lookup_units', 'name')],
            'is_active' => 'nullable|boolean'

        ];
    }

    public function getValidationRulesForUpdate(&$reqParams)
    {
        return [
            'name' => ['required', Rule::unique('lookup_units', 'name')->ignore($reqParams['id'], 'id')],
            'is_active' => 'nullable|boolean'

        ];
    }

    public function applyListFilter(Builder &$query, &$filters): void
    {
        $filterParams = $filters['filter'] ?? request()->input('filter', []);

        if (!empty($filterParams['name'])) {
            $query->where('name', 'LIKE', '%' . $filterParams['name'] . '%');
        }

        if (isset($filterParams['is_active']) && $filterParams['is_active'] !== '') {
            $isActive = (int)$filterParams['is_active'];
            if (in_array($isActive, [0, 1], true)) {
                $query->where('is_active', $isActive);
            }
        }
    }
}
