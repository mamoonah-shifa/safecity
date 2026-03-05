<?php

namespace App\Http\Controllers\Api\Admin;

use App\Helpers\CommonHelper;
use App\Http\Controllers\Api\BaseController;
use App\Models\Role;
use App\Models\LookupUserIcon;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * Class RoleController
 *
 * @package namespace App\Http\Controllers\Api\Admin\RoleController
 */
class RoleController extends BaseController
{
    static $requestParamForCreate = [
        'name',
        'is_active',
        'can_view_as_po',
        'feature_ids',
        'feature_ids_name',
        'permissions',
        'lookup_user_icon_id',
        'violation_ids'
    ];
    static $requestParamForUpdate = [
        'id',
        'name',
        'is_active',
        'can_view_as_po',
        'feature_ids',
        'feature_ids_name',
        'permissions',
        'lookup_user_icon_id',
        'violation_ids'
    ];
    static $validationMessagesForCreate = [
        'name.required' => 'name is required.',
        'name.unique' => 'name has already been taken.'
    ];
    static $validationMessagesForUpdate = [
        'id.required' => 'Id is required.',
        'name.required' => 'name is required.',
        'name.unique' => 'name has already been taken.'
    ];
    public function __construct()
    {
        parent::__construct(Role::class);
    }
    public function getValidationRulesForCreate(&$reqParams)
    {
        return [
            'name' => ['required', Rule::unique('roles', 'name')],
        ];
    }
    public function getValidationRulesForUpdate(&$reqParams)
    {
        return [
            'id' => 'required',
            'name' => ['required', Rule::unique('roles', 'name')->ignore($reqParams['id'], 'id')],
        ];
    }
    public function create(Request $request)
    {
        $requestId = uniqid('req_'); // For tracing in logs
        try {
            Log::info('Assign Permission API initiated', [
                'payload' => $request->all()
            ]);
            $authUser = Auth::user();
            $superAdminId = Role::where('name', 'Super Admin')->value('id');
            if ($authUser->role_id !== $superAdminId) {
                Log::warning('Access denied: Only Super Admin can assign permissions', [
                    'requested_by' => $authUser->id,
                    'role_id' => $authUser->role_id
                ]);
                return $this->sendBadRequest("Access denied: Only Super Admin can assign permissions");
            }
            $reqParams = CommonHelper::filterEmptyValues($request->json()->all());
            $reqParams = Arr::only($reqParams, $this->getRequestParamForCreate());
            Log::info('Filtered request parameters', [
                'reqParams' => $reqParams
            ]);
            $validator = $this->applyValidationForCreate($reqParams);
            if ($validator->fails()) {
                Log::warning('Validation failed for Assign Permission API', [
                    'request_id' => $requestId,
                    'errors' => $validator->errors()
                ]);
                return $this->sendBadRequest($validator->errors());
            }
            $permissions = $reqParams['permissions'] ?? [];
            $featureData = [];
            $featureIds = [];
            if (!empty($permissions)) {
                Log::info('Processing permissions', [
                    'request_id' => $requestId
                ]);
                foreach ($permissions as $permission) {
                    // Validate Feature
                    $feature = DB::table('features')
                        ->where('id', $permission['feature_id'])
                        ->select('id', 'name')
                        ->first();
                    if (!$feature) {
                        Log::warning('Feature not found, skipping', [
                            'request_id' => $requestId,
                            'feature_id' => $permission['feature_id']
                        ]);
                        continue;
                    }
                    // Validate Operations
                    $operations = DB::table('feature_operations')
                        ->whereIn('id', $permission['operation_ids'])
                        ->select('id', 'name')
                        ->get()
                        ->toArray();
                    $featureData[] = [
                        'feature_id' => $feature->id,
                        'feature_name' => $feature->name,
                        'operation_ids' => $permission['operation_ids'],
                        'operation_ids_name' => $operations
                    ];
                    $featureIds[] = $feature->id;
                }
            }
            // Attach processed permission data
            $reqParams['feature_ids'] = $featureIds;
            $reqParams['feature_ids_name'] = $featureData;
            if (isset($reqParams['can_view_as_po'])) {
                $reqParams['can_view_as_po'] = (bool) $reqParams['can_view_as_po'];
            }

            //violation category subcategory
            if (!empty($reqParams['violation_ids'])) {

                // fetch violations with category
                $violations = DB::table('lookup_violation_types as v')
                    ->join('lookup_violation_categories as c', 'c.id', '=', 'v.violation_category_id')
                    ->whereIn('v.id', $reqParams['violation_ids'])
                    ->select(
                        'v.id',
                        'v.name',
                        'v.violation_category_id',
                        'c.name as violation_category_name'
                    )
                    ->orderBy('c.id')
                    ->get();

                $grouped = [];

                foreach ($violations as $v) {
                    if (!isset($grouped[$v->violation_category_id])) {
                        $grouped[$v->violation_category_id] = [
                            'violation_category_id' => $v->violation_category_id,
                            'violation_category_name' => $v->violation_category_name,
                            'subcategories' => []
                        ];
                    }

                    $grouped[$v->violation_category_id]['subcategories'][] = [
                        'id' => $v->id,
                        'name' => $v->name
                    ];
                }

                $reqParams['violation_ids_name'] = array_values($grouped);
            }

            Log::info('Final permission structure prepared', [
                'request_id' => $requestId,
                'feature_ids' => $featureIds,
                'feature_ids_name' => $featureData
            ]);
            $this->applyBeforeCreate($reqParams, $model, $validator);
            Log::info('Creating user/role record', [
                'request_id' => $requestId,
                'reqParams' => $reqParams
            ]);

            // ------------------------------------
            // HANDLE ROLE ICON
            // ------------------------------------
            if (isset($reqParams['lookup_user_icon_id'])) {
                $icon = LookupUserIcon::find($reqParams['lookup_user_icon_id']);

                if ($icon) {
                    $reqParams['icon_id'] = $icon->id;
                    $reqParams['icon_path'] = $icon->icon_path;
                }

                unset($reqParams['lookup_user_icon_id']);
            }

            $model = $this->modelClass::create($reqParams);
            Log::info('Model created successfully', [
                'request_id' => $requestId,
                'model_id' => $model->id,
            ]);
            $this->applyAfterCreate($reqParams, $model, $validator);
            $role = DB::table('roles')->where('id', $model->role_id)->first();
            $responseKey = self::getModelClassSnakeCase($model);
            $response = [$responseKey => $model];
            Log::info('Assign Permission API completed successfully', [
                'request_id' => $requestId,
                'model_id' => $model->id,
            ]);
            return $this->sendOk($response);
        } catch (\Throwable $e) {
            Log::error('Unexpected error in Assign Permission API', [
                'request_id' => $requestId,
                'error' => $e->getMessage(),
                'line' => $e->getLine(),
                'file' => $e->getFile(),
                'trace' => $e->getTraceAsString(),
            ]);
            return $this->sendInternalServerError($e);
        }
    }
    public function update(Request $request)
    {
        $requestId = uniqid('req_'); // For tracing
        try {
            Log::info('Update Permission API initiated', [
                'request_id' => $requestId,
                'requested_by' => Auth::id(),
                'payload' => $request->all()
            ]);
            $authUser = Auth::user();
            if ($authUser->role_id !== 5) {
                return $this->sendBadRequest("Access denied: Only Super Admin can update permissions");
            }
            $reqParams = CommonHelper::filterEmptyValues($request->json()->all());
            $reqParams = Arr::only($reqParams, $this->getRequestParamForUpdate());
            $validator = $this->applyValidationForUpdate($reqParams);
            if ($validator->fails()) {
                return $this->sendBadRequest($validator->errors());
            }
            $model = $this->modelClass::find($reqParams['id']);
            if (!$model) {
                return $this->sendBadRequest(['id' => 'Record does not exist']);
            }
            // Process permissions
            if (isset($reqParams['permissions'])) {
                $featureData = [];
                $featureIds = [];
                foreach ($reqParams['permissions'] as $permission) {
                    $feature = DB::table('features')->where('id', $permission['feature_id'])->select('id', 'name')->first();
                    if (!$feature)
                        continue;
                    $operations = DB::table('feature_operations')
                        ->whereIn('id', $permission['operation_ids'])
                        ->select('id', 'name')
                        ->get()
                        ->toArray();
                    $featureData[] = [
                        'feature_id' => $feature->id,
                        'feature_name' => $feature->name,
                        'operation_ids' => $permission['operation_ids'],
                        'operation_ids_name' => $operations
                    ];
                    $featureIds[] = $feature->id;
                }
                $reqParams['feature_ids'] = $featureIds;
                $reqParams['feature_ids_name'] = $featureData;
            }
            if (isset($reqParams['can_view_as_po'])) {
                $reqParams['can_view_as_po'] = (bool) $reqParams['can_view_as_po'];
            }

            if (!empty($reqParams['violation_ids'])) {

                // fetch violations with category
                $violations = DB::table('lookup_violation_types as v')
                    ->join('lookup_violation_categories as c', 'c.id', '=', 'v.violation_category_id')
                    ->whereIn('v.id', $reqParams['violation_ids'])
                    ->select(
                        'v.id',
                        'v.name',
                        'v.violation_category_id',
                        'c.name as violation_category_name'
                    )
                    ->orderBy('c.id')
                    ->get();

                $grouped = [];

                foreach ($violations as $v) {
                    if (!isset($grouped[$v->violation_category_id])) {
                        $grouped[$v->violation_category_id] = [
                            'violation_category_id' => $v->violation_category_id,
                            'violation_category_name' => $v->violation_category_name,
                            'subcategories' => []
                        ];
                    }

                    $grouped[$v->violation_category_id]['subcategories'][] = [
                        'id' => $v->id,
                        'name' => $v->name
                    ];
                }

                $reqParams['violation_ids_name'] = array_values($grouped);
            }

            // Optional hook
            $this->applyBeforeUpdate($reqParams, $model, $validator);

            // ------------------------------------
            // HANDLE ROLE ICON UPDATE
            // ------------------------------------
            if (isset($reqParams['lookup_user_icon_id'])) {
                $icon = LookupUserIcon::find($reqParams['lookup_user_icon_id']);

                if ($icon) {
                    $reqParams['icon_id'] = $icon->id;
                    $reqParams['icon_path'] = $icon->icon_path;
                }

                unset($reqParams['lookup_user_icon_id']);
            }

            $model->update($reqParams);
            // Optional hook after update
            if (method_exists($this, 'applyAfterUpdate')) {
                $this->applyAfterUpdate($reqParams, $model, $validator);
            }
            $responseKey = self::getModelClassSnakeCase($model);
            $response = [$responseKey => $model];
            return $this->sendOk($response);
        } catch (\Throwable $e) {
            return $this->sendInternalServerError($e);
        }
    }
    public function find(Request $request, $id)
    {
        try {
            $response = [];
            $model = $this->modelClass::with('icon')->find($id);

            if (!$model) {
                return $this->sendBadRequest(['id' => 'Record does not exist']);
            }
            $model = $this->applyFindFilterBeforeReturn($request, $id, $model);

            if (isset($model->feature_ids_name)) {
                $model->permissions = $model->feature_ids_name;
            } else {
                $model->permissions = [];
            }

            $model->violation = $model->violation_ids_name ?? [];


            $model->lookup_user_icon_id = $model->icon?->id;

            $model->violation = $model->violation_ids_name ?? [];

            $response[self::getModelClassSnakeCase($model)] = $model->toArray();
            return $this->sendOk($response);
        } catch (\Throwable $e) {
            Log::error($e);
            return $this->sendInternalServerError($e);
        }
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

            // build query
            $query = $this->modelClass::with(['icon']);
            $this->applyListFilter($query, $filters);


            $response = $this->buildQueryResponse($query, $request, $select, $page, $page_size, $sort_by);
        } catch (Throwable $e) {
            Log::error($e);
            return $this->sendInternalServerError($e);
        }
        return $this->sendOk($response);
    }
    /* public function list(Request $request)
    {
        try {
            $roles = Role::select('id', 'name', 'is_active')->orderBy('id', 'desc')->get();
            return $this->sendOk([
                'data' => $roles
            ]);
        } catch (\Throwable $e) {
            return $this->sendInternalServerError($e);
        }
    } */
}
