<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Api\BaseController;
use App\Models\LookupCity;
use Illuminate\Validation\Rule;
use Illuminate\Database\Eloquent\Builder;

/**
 * Class LookupCityController
 *
 * @package namespace App\Http\Controllers\Api\Admin\LookupCityController
 */
class LookupCityController extends BaseController
{
    static $requestParamForCreate = [
        'name ',
        'country_id',
        'state_id',
        'district_id',
        'status'
    ];

    static $requestParamForUpdate = [
        'id',
        'name ',
        'country_id',
        'state_id',
        'district_id',
        'status'
    ];

    static $validationMessagesForCreate = [
        'name.required' => 'Name is required.',
    ];

    static $validationMessagesForUpdate = [
        'id.required' => 'Id is required.',
        'name.required' => 'Name is required.',
    ];

    public function __construct()
    {
        parent::__construct(LookupCity::class);
    }

    public function getValidationRulesForCreate(&$reqParams)
    {
        return [
            'name' => ['required', Rule::unique('lookup_cities', 'name')],
        ];
    }
    public function getValidationRulesForUpdate(&$reqParams)
    {
        return [
            'name' => ['required', Rule::unique('lookup_cities', 'name')->ignore($reqParams['id'], 'id')],
        ];
    }

    public function applyListFilter(Builder &$query, &$filters): void
    {
        if (array_key_exists('name', $filters) && !empty($filters['name'])) {
            $query->where('name', 'LIKE', '%' . $filters['name'] . '%');
        }

        if (array_key_exists('district_id', $filters) && !empty($filters['district_id'])) {
            $query->where('district_id', $filters['district_id']);
        }

        if (array_key_exists('district_id_name', $filters) && !empty($filters['district_id_name'])) {
            $query->where('district_id_name', 'LIKE', '%' . $filters['district_id_name'] . '%');
        }

        if (array_key_exists('status', $filters) && !empty($filters['status']) && $filters['status'] !== 'all') {
            $query->where('status', $filters['status']);
        }
    }
}
