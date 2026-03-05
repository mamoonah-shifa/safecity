<?php

namespace App\Http\Controllers\Api\Admin;


use App\Http\Controllers\Api\BaseController;
use App\Models\Camera;
use App\Models\LookupArea;
use App\Models\Location;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Arr;

/**
 * Class CameraController
 *
 * @package namespace App\Http\Controllers\Api\Admin\LocationController
 */
class CameraController extends BaseController
{
    static $requestParamForCreate = [
        'reference_camera_id',
        'name',
        'location_id',
        'location_id_name',
        'state_id',
        'state_id_name',
        'district_id',
        'district_id_name',
        'city_id',
        'city_id_name',
        'area_id',
        'area_id_name',
        'status',

    ];

    static $requestParamForUpdate = [
        'id',
        'reference_camera_id',
        'name',
        'location_id',
        'location_id_name',
        'state_id',
        'state_id_name',
        'district_id',
        'district_id_name',
        'city_id',
        'city_id_name',
        'area_id',
        'area_id_name',
        'status',
    ];

    static $validationMessagesForCreate = [
        'reference_camera_id.required' => 'Reference Camera ID is required.',
        'name.required' => 'name is required.',
        'location_id.required' => 'location_id is required.',
        'reference_camera_id.unique' => 'Reference Camera ID has already been taken.',
        'name.unique' => 'name has already been taken.'

    ];

    static $validationMessagesForUpdate = [
        'id.required' => 'Id is required.',
        'reference_camera_id.required' => 'Reference Camera ID is required.',
        'name.required' => 'name is required.',
        'location_id.required' => 'location_id is required.',
        'reference_camera_id.unique' => 'Reference Camera ID has already been taken.',
        'name.unique' => 'name has already been taken.'
    ];

    public function __construct()
    {
        parent::__construct(Camera::class);
    }

    public function getValidationRulesForCreate(&$reqParams)
    {
        return [
            'reference_camera_id' => ['required', Rule::unique('cameras', 'reference_camera_id')],
            'name' => ['required', Rule::unique('cameras', 'name')],
            'status' => 'required|string|in:active,inactive',
        ];
    }
    public function getValidationRulesForUpdate(&$reqParams)
    {
        return [
            'reference_camera_id' => ['required', Rule::unique('cameras', 'reference_camera_id')->ignore($reqParams['id'], 'id')],
            'name' => ['required', Rule::unique('cameras', 'name')->ignore($reqParams['id'], 'id')],
            'status' => 'required|string|in:active,inactive',
        ];
    }

    public function applyListFilter(Builder &$query, &$filters): void
    {
        $filterMap = [
            'name' => 'like',
            'city_id_name' => 'like',
            'area_id_name' => 'like',
            'location_id_name' => 'like',
            'reference_camera_id' => 'like',
            'city_id' => '=',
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
