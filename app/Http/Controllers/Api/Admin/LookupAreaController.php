<?php

namespace App\Http\Controllers\Api\Admin;


use App\Http\Controllers\Api\BaseController;
use App\Models\LookupArea;
use Illuminate\Validation\Rule;
use Illuminate\Database\Eloquent\Builder;

/**
 * Class LookupAreaController
 *
 * @package namespace App\Http\Controllers\Api\Admin\LookupAreaController
 */
class LookupAreaController extends BaseController
{
    static $requestParamForCreate = [
        'name',
        'latitude',
        'longitude',
        'district_id',
        'district_id_name',
        'city_id',
        'city_id_name',
        'status'
    ];

    static $requestParamForUpdate = [
        'id',
        'name',
        'latitude',
        'longitude',
        'district_id',
        'district_id_name',
        'city_id',
        'city_id_name',
        'status'
    ];

    static $validationMessagesForCreate = [
        'name.required' => 'name is required.',
        'city_id.required' => 'city_id is required.',
        'name.unique' => 'name has already been taken.',

    ];

    static $validationMessagesForUpdate = [
        'id.required' => 'Id is required.',
        'city_id.required' => 'city_id is required.',
        'name.unique' => 'name has already been taken.',
    ];

    public function __construct()
    {
        parent::__construct(LookupArea::class);
    }

    public function getValidationRulesForCreate(&$reqParams)
    {
        return [
            'name' => ['required', Rule::unique('lookup_areas', 'name')],
        ];
    }
    public function getValidationRulesForUpdate(&$reqParams)
    {
        return [
            'name' => ['required', Rule::unique('lookup_areas', 'name')->ignore($reqParams['id'], 'id')],
        ];
    }

    public function applyListFilter(Builder &$query, &$filters): void
    {
        $filterMap = [
            'name' => 'like',
            'district_id_name' => 'like',
            'city_id_name' => 'like',
            'latitude' => 'like',
            'longitude' => 'like',
            'district_id' => '=',
            'city_id' => '=',
        ];

        foreach ($filterMap as $field => $operator) {
            if (!isset($filters[$field]) || $filters[$field] === '') {
                continue;
            }

            $operator === 'like'
                ? $query->where($field, 'LIKE', "%{$filters[$field]}%")
                : $query->where($field, $operator, $filters[$field]);
        }

        if (!empty($filters['status']) && $filters['status'] !== 'all') {
            $query->where('status', $filters['status']);
        }
    }

}
