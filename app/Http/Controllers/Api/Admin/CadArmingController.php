<?php

namespace App\Http\Controllers\Api\Admin;

use App\Enums\ViolationType;
use App\Helpers\CommonHelper;
use App\Http\Controllers\Api\BaseController;
use App\Models\CadArming;
use App\Models\LookupViolationType;
use App\Models\VehicleManufacture;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Throwable;

class CadArmingController extends BaseController
{
    static $requestParamForCreate = [
        'violation_category_id',
        'violation_category_id_name',
        'violation_subcategory_id',
        'violation_subcategory_id_name',
        'vehicle_manufacture_id',
        'vehicle_manufacture_id_name',
        'created_by_user_id',
        'created_by_user_id_name',
        'vehicle_color_id',
        'vehicle_color_id_name',
        'armed_by_user_id',
        'armed_by_user_id_name',
        'num_plate',
        'reason',
        'priority',
        'status',
        'disarmed_by',
        'deleted_at',
        'created_at',
        'updated_at',

    ];

    static $requestParamForUpdate = [
        'id',
        'violation_category_id',
        'violation_category_id_name',
        'violation_subcategory_id',
        'violation_subcategory_id_name',
        'vehicle_manufacture_id',
        'vehicle_manufacture_id_name',
        'created_by_user_id',
        'created_by_user_id_name',
        'vehicle_color_id',
        'vehicle_color_id_name',
        'armed_by_user_id',
        'armed_by_user_id_name',
        'num_plate',
        'reason',
        'priority',
        'status',
        'disarmed_by',
        'deleted_at',
        'created_at',
        'updated_at',
    ];

    static $validationMessagesForCreate = [
        'violation_category_id.required' => 'Violation category ID is required.',
        'num_plate.required' => 'num_plate is required.',
        'status.required' => 'Status is required.',
        'num_plate.unique' => 'num_plate has already been taken.'

    ];

    static $validationMessagesForUpdate = [
        'id.required' => 'Id is required.',
        'violation_category_id.required' => 'violation_category_id is required.',
        'num_plate.required' => 'num_plate is required.',
        'status.required' => 'status is required.',
        'num_plate.unique' => 'Num Plate has already been taken.',
    ];

    public function __construct()
    {
        parent::__construct(CadArming::class);
    }

    public function getValidationRulesForCreate(&$reqParams)
    {
        return [
            'violation_category_id' => ['required', Rule::unique('lookup_violation_types', 'violation_category_id')],
            'status' => 'required|string|in:armed,disarmed,pending',
        ];
    }
    public function getValidationRulesForUpdate(&$reqParams)
    {
        return [
            'violation_category_id' => ['required', Rule::unique('lookup_violation_types', 'violation_category_id')->ignore($reqParams['id'], 'id')],
            'status' => 'required|string|in:armed,disarmed,pending',
        ];
    }

    public function applyBeforeCreate(&$reqParams, &$model, &$validation): void
    {
        // Add any pre-processing logic here if needed
        $violationCategory = LookupViolationType::where('id', $reqParams['violation_category_id'])->first();
        log::info('Violation Category: ' . print_r($violationCategory, true));
        if ($violationCategory) {
            $reqParams['violation_category_id_name'] = $violationCategory->name;
            $reqParams['violation_subcategory_id'] = $violationCategory->violation_category_id;
            $reqParams['violation_subcategory_id_name'] = $violationCategory->violation_category_id_name;
        }
        $vehicleManufacture = VehicleManufacture::where('id', $reqParams['vehicle_manufacture_id'])->first();
        if ($vehicleManufacture) {
            $reqParams['vehicle_manufacture_id_name'] = $vehicleManufacture->manufacture_name;
        }
        if (!empty($reqParams['vehicle_color_id'])) {

            $vehicleColor = DB::table('violations')
                ->whereNotNull('anpr_vehicle_color')
                ->where('anpr_vehicle_color', '!=', '')
                ->orderBy('anpr_vehicle_color')
                ->distinct()
                ->pluck('anpr_vehicle_color')
                ->values()
                ->get($reqParams['vehicle_color_id'] - 1);

            Log::info("Vehicle Color: " . $vehicleColor);

            if ($vehicleColor) {
                $reqParams['vehicle_color_id_name'] = $vehicleColor;
            }
        } else {
            Log::warning('vehicle_color_id not present in reqParams', [
                'reqParams_keys' => array_keys($reqParams)
            ]);
        }

        $authUser = auth()->user();
        Log::info('Authenticated User: ' . $authUser->id . ' - ' . $authUser->full_name);
        $reqParams['created_by_user_id'] = $authUser->id;
        $reqParams['created_by_user_id_name'] = $authUser->full_name;
        $reqParams['armed_by_user_id'] = $authUser->id;
        $reqParams['armed_by_user_id_name'] = $authUser->full_name;
    }

    public function fetchViolationCategories(Request $request)
    {
        try {
            $armingCategories = LookupViolationType::where('violation_category_id_name', 'Arming')->get();

            return $this->sendOk(['arming_categories' => $armingCategories]);
        } catch (Throwable $e) {
            Log::error($e);
            return $this->sendInternalServerError($e);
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
    

    public function applyListFilter(Builder &$query, &$filters): void
    {
        if (!empty($filters['num_plate'])) {
            $query->where('num_plate', 'like', '%' . $filters['num_plate'] . '%');
        }

        if (!empty($filters['reason'])) {
            $query->where('reason', 'like', '%' . $filters['reason'] . '%');
        }

        if (!empty($filters['priority'])) {
            $query->where('priority', $filters['priority']);
        }

        if (!empty($filters['vehicle_manufacture_id'])) {
            $query->where('vehicle_manufacture_id', $filters['vehicle_manufacture_id']);
        }

        if (!empty($filters['vehicle_color_id'])) {
            $query->where('vehicle_color_id', $filters['vehicle_color_id']);
        }

        if (!empty($filters['model'])) {
            $query->where('model', 'like', '%' . $filters['model'] . '%');
        }

        if (!empty($filters['created_by'])) {
            $query->where(
                'created_by_user_id_name',
                'like',
                '%' . $filters['created_by'] . '%'
            );
        }

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }
    }
}
