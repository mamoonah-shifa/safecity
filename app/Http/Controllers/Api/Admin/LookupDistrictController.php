<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Api\BaseController;
use App\Models\LookupDistrict;
use Illuminate\Validation\Rule;
use Illuminate\Database\Eloquent\Builder;

/**
 * Class LookupDistrictController
 *
 * @package namespace App\Http\Controllers\Api\Admin\LookupDistrictController
 */
class LookupDistrictController extends BaseController
{
    static $requestParamForCreate = [
        'name',
        'country_id',
        'country_id_name',
        'state_id',
        'state_id_name',
        'status'
    ];

    static $requestParamForUpdate = [
        'id',
        'name ',
        'country_id',
        'country_id_name',
        'state_id',
        'state_id_name',
        'status'
    ];

    static $validationMessagesForCreate = [
        'name.required' => 'name is required.',
        // 'country_id.required' => 'Country is required.',
        // 'state_id.required' => 'State is required.',
        // 'district_id.required' => 'District is required.',
    ];

    static $validationMessagesForUpdate = [
        'id.required' => 'Id is required.',
        'name.required' => 'name is required.',
        // 'country_id.required' => 'Country is required.',
        // 'state_id.required' => 'State is required.',
        // 'district_id.required' => 'District is required.',
    ];

    public function __construct()
    {
        parent::__construct(LookupDistrict::class);
    }

    public function getValidationRulesForCreate(&$reqParams)
    {
        return [
            'name' => ['required', Rule::unique('locations', 'name')],
            // 'is_active' => 'nullable|boolean'
        ];
    }
    public function getValidationRulesForUpdate(&$reqParams)
    {
        return [
            'name' => ['required', Rule::unique('locations', 'name')],
            // 'is_active' => 'nullable|boolean',
        ];
    }

    public function applyListFilter(Builder &$query, &$filters): void {}
}
