<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Api\BaseController;
use App\Models\Location;
use App\Helpers\CommonHelper;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Log;


/**
 * Class LocationController
 *
 * @package namespace App\Http\Controllers\Api\Admin\LocationController
 */
class LocationController extends BaseController
{


    static $requestParamForCreate = [
        'name',
        'latitude',
        'longitude',
        'district_id',
        'district_id_name',
        'city_id',
        'city_id_name',
        'area_id',
        'area_id_name',
        'forward_area_ids',
        'forward_area_ids_name',
        'reference_location_id',
        'location_order_number',
        'forward_location_ids',
        'forwarded_location_count',
        'forward_location_ids_name',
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
        'area_id',
        'area_id_name',
        'forward_area_ids',
        'forward_area_ids_name',
        'reference_location_id',
        'location_order_number',
        'forward_location_ids',
        'forwarded_location_count',
        'forward_location_ids_name',
        'status'
    ];

    static $validationMessagesForCreate = [
        'name.required' => 'Name is required.',
        'name.unique' => 'Name has already been taken.',
        'latitude.required' => 'Latitude is required.',
        'longitude.required' => 'Longitude is required.',
        'city_id.required' => 'City ID is required.',
        'area_id.required' => 'Area ID is required.',
        'reference_location_id.unique' => 'Reference Location ID has already been taken.',
        'reference_location_id.required' => 'Reference Location ID is required.'

    ];

    static $validationMessagesForUpdate = [
        'id.required' => 'Id is required.',
        'name.required' => 'Name is required.',
        'name.unique' => 'Name has already been taken.',
        'latitude.required' => 'Latitude is required.',
        'longitude.required' => 'Longitude is required.',
        'city_id.required' => 'City ID is required.',
        'area_id.required' => 'Area ID is required.',
        'reference_location_id.unique' => 'Reference Location ID has already been taken.',
        'reference_location_id.required' => 'Reference Location ID is required.'
    ];

    public function __construct()
    {
        parent::__construct(Location::class);
    }

    public function getValidationRulesForCreate(&$reqParams)
    {
        return [
            'name' => ['required', Rule::unique('locations', 'name')],
            'latitude' => ['required', Rule::unique('locations', 'latitude')],
            'longitude' => ['required', Rule::unique('locations', 'longitude')],
            'city_id' => 'required|integer|exists:lookup_cities,id',
            'reference_location_id' => ['required', Rule::unique('locations', 'reference_location_id')],
        ];
    }
    public function getValidationRulesForUpdate(&$reqParams)
    {
        return [
            'name' => ['required', Rule::unique('locations', 'name')->ignore($reqParams['id'], 'id')],
            'latitude' => ['required', Rule::unique('locations', 'latitude')],
            'longitude' => ['required', Rule::unique('locations', 'longitude')],
            'city_id' => 'required|integer|exists:lookup_cities,id',
            'reference_location_id' => ['required', Rule::unique('locations', 'reference_location_id')->ignore($reqParams['id'], 'id')],
        ];
    }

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

            $query = Location::query();

            $this->applyListFilter($query, $filters);

            if (isset($filters['unique']) && $filters['unique'] == true) {
                $fromDate = now()->subDays(365);
                $toDate   = now();

                $query->whereIn('reference_location_id', function ($sub) use ($fromDate, $toDate) {

                    $sub->select('anpr_reference_location_id')
                        ->from('violations')
                        ->whereBetween('created_at', [$fromDate, $toDate])
                        ->whereNotNull('anpr_reference_location_id');
                });
            }

            $response = $this->buildQueryResponse(
                $query,
                $request,
                $select,
                $page,
                $page_size,
                $sort_by
            );
        } catch (\Throwable $e) {
            Log::error($e);
            return $this->sendInternalServerError($e);
        }

        return $this->sendOk($response);
    }

    public function applyListFilter(Builder &$query, &$filters): void
    {
        if (!empty($filters['forward_area_ids'])) {
            $forwardIds = $filters['forward_area_ids'];
            if (!is_array($forwardIds)) {
                $forwardIds = explode(',', $forwardIds);
            }
            $query->whereIn('area_id', $forwardIds);
        }

        $filterMap = [
            'name'            => 'like',
            'latitude'        => 'like',
            'longitude'       => 'like',
            'city_id_name'    => 'like',
            'district_id_name' => 'like',
            // 'area_id'         => '=',
            'city_id'         => 'in_or_equal',
            'status'          => '=',
        ];

        foreach ($filterMap as $field => $operator) {
            if (empty($filters[$field])) continue;

            $value = $filters[$field];

            if ($operator === 'like') {
                $query->where($field, 'LIKE', "%{$value}%");
            } elseif ($operator === 'in_or_equal') {
                is_array($value)
                    ? $query->whereIn($field, $value)
                    : $query->where($field, $value);
            } else {
                $query->where($field, $operator, $value);
            }
        }
    }
}
