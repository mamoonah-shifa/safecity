<?php
namespace App\Http\Controllers\Api\Citizen;
use App\Helpers\CommonHelper;
use App\Helpers\WebSocketClientHelper;
use App\Http\Controllers\Api\BaseController;
use App\Models\Feature;
use App\Models\FeatureOperation;
use App\Models\User;
use App\Models\UserFeaturePermissions;
use App\Models\UserPingAlerts;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Throwable;
class UserController extends BaseController
{
    static $requestParamForCreate = [
        'username',
        'full_name',
        'password',
        'dial_code',
        'mobile_number',
        'address',
        'role_id',
        'shift_start_time',
        'shift_end_time',
        'extension',
        'role_id_name',
        'location_ids_name',
        'location_ids',
        'violation_type_ids',
        'status',
        'permissions',
        'can_view_as_po',
    ];
    static $requestParamForUpdate = [
        'id',
        'username',
        'full_name',
        'password',
        'dial_code',
        'mobile_number',
        'address',
        'shift_start_time',
        'shift_end_time',
        'extension',
        'role_id',
        'location_ids',
        'violation_type_ids',
        'status',
        'permissions',
        'can_view_as_po',
    ];
    static $validationMessagesForCreate = [
        'username.required' => 'Username is required.',
        'username.unique' => 'Username has already been taken.',
        'full_name.required' => 'Full name is required.',
    ];
    static $validationMessagesForUpdate = [
        'id.required' => 'Id is required.',
        'username.required' => 'Username is required.',
        'username.unique' => 'Username has already been taken.',
        'full_name.required' => 'Full name is required.',
    ];
    public function __construct()
    {
        parent::__construct(User::class);
    }
    public function getValidationRulesForCreate(&$reqParams)
    {
        return [
            'username' => ['required', Rule::unique('users', 'username')],
            'full_name' => 'required',
        ];
    }
    public function getValidationRulesForUpdate(&$reqParams)
    {
        return [
            'id' => 'required',
            'username' => ['required', Rule::unique('users', 'username')->ignore($reqParams['id'], 'id')],
            'full_name' => 'required',
        ];
    }
    public function applyBeforeCreate(&$reqParams, &$model, &$validation): void
    {
        $reqParams['user_type_id'] = \App\Enums\UserTypeId::CITIZEN_PORTAL_APP_USER;
        Log::info($reqParams);
        if (!empty($reqParams['password']))
            $reqParams['password'] = Hash::make($reqParams['password']);

    }
    /* public function applyBeforeUpdate(&$reqParams, &$model, &$validation): void
    {
        Log::info($reqParams);
        if (!empty($reqParams['password']))
            $reqParams['password'] = Hash::make($reqParams['password']);
    } */
    /* public function applyBeforeUpdate(&$reqParams, &$model, &$validation): void
    {
        Log::info('User update request:', $reqParams);
        if (!empty($reqParams['password'])) {
            // Fetch existing user to compare passwords
            $existingUser = User::find($reqParams['id']);
            if ($existingUser) {
                // Check if new password is actually different
                if (!Hash::check($reqParams['password'], $existingUser->password)) {
                    // Hash the new password
                    $reqParams['password'] = Hash::make($reqParams['password']);
                    // ✅ Notify via WebSocket (custom helper)
                    WebSocketClientHelper::notifyUserPasswordChange($existingUser->id);
                    Log::info("Password changed for user_id={$existingUser->id}, triggering logout for all sessions.");
                } else {
                    // Same password, ignore update
                    unset($reqParams['password']);
                    Log::info("Password unchanged for user_id={$existingUser->id}, skipping rehash.");
                }
            }
        }
    } */
    public function applyBeforeUpdate(&$reqParams, &$model, &$validation): void
    {
        Log::info('User Update Params:', $reqParams);
        $existingUser = User::find($reqParams['id'] ?? null);
        if (!$existingUser)
            return;
        if (!empty($reqParams['password'])) {
            if (!Hash::check($reqParams['password'], $existingUser->password)) {
                $reqParams['password'] = Hash::make($reqParams['password']);
                $data = [
                    'user_id' => $existingUser->id,
                    'username' => $existingUser->username,
                    'action' => 'logout_due_to_password_change',
                    'message' => 'Password changed. Force logout all sessions.'
                ];
                WebSocketClientHelper::notifyUserPasswordChange($data);
                Log::info("Password changed — notifying socket server for logout", ['user_id' => $existingUser->id]);
            } else {
                Log::info("Password unchanged — skipping socket notification");
                unset($reqParams['password']);
            }
        }
    }
    public function applyAfterCreate(&$reqParams, &$model, &$validation): void
    {
        try {

            Log::info('applyAfterCreate: Permission assignment started', [
                'user_id' => $model->id ?? null,
                'has_permissions' => !empty($reqParams['permissions']),
            ]);

            if (empty($reqParams['permissions']) || !is_array($reqParams['permissions'])) {
                Log::info('applyAfterCreate: No permissions provided, skipping', [
                    'user_id' => $model->id ?? null
                ]);
                return;
            }

            $validated = validator($reqParams, [
                'permissions' => 'required|array|min:1',
                'permissions.*.feature_id' => 'required|exists:features,id',
                'permissions.*.operation_ids' => 'required|array|min:1',
                'permissions.*.operation_ids.*' => 'exists:feature_operations,id',
                'can_view_as_po' => 'sometimes|boolean',
            ])->validate();

            $featureData = [];
            $featureIds = [];

            foreach ($validated['permissions'] as $permission) {

                Log::debug('applyAfterCreate: Processing feature permission', [
                    'user_id' => $model->id,
                    'feature_id' => $permission['feature_id'],
                    'operation_ids' => $permission['operation_ids'],
                ]);

                $feature = DB::table('features')
                    ->where('id', $permission['feature_id'])
                    ->select('id', 'name')
                    ->first();

                if (!$feature) {
                    Log::warning('applyAfterCreate: Feature not found, skipping', [
                        'user_id' => $model->id,
                        'feature_id' => $permission['feature_id'],
                    ]);
                    continue;
                }

                $operations = DB::table('feature_operations')
                    ->whereIn('id', $permission['operation_ids'])
                    ->select('id', 'name')
                    ->get()
                    ->toArray();

                if (empty($operations)) {
                    Log::warning('applyAfterCreate: No valid operations found for feature', [
                        'user_id' => $model->id,
                        'feature_id' => $feature->id,
                        'operation_ids' => $permission['operation_ids'],
                    ]);
                }

                $featureData[] = [
                    'feature_id' => $feature->id,
                    'feature_name' => $feature->name,
                    'operation_ids' => $permission['operation_ids'],
                    'operation_ids_name' => $operations,
                ];

                $featureIds[] = $feature->id;
            }

            $model->update([
                'feature_ids' => $featureIds,
                'feature_ids_name' => $featureData,
                'can_view_as_po' => $validated['can_view_as_po'] ?? false,
                'updated_at' => now(),
            ]);

            Log::info('applyAfterCreate: Permissions assigned successfully', [
                'user_id' => $model->id,
                'feature_count' => count($featureIds),
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {

            Log::error('applyAfterCreate: Validation failed while assigning permissions', [
                'user_id' => $model->id ?? null,
                'errors' => $e->errors(),
            ]);

            // bubble up so create() transaction can rollback
            throw $e;

        } catch (\Throwable $e) {

            Log::critical('applyAfterCreate: Unexpected error while assigning permissions', [
                'user_id' => $model->id ?? null,
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);

            throw $e;
        }
    }



    public function applyListFilter(Builder &$query, &$filters): void
    {
        $query->with(['role', 'locations']);

        $filterMap = [
            'full_name' => 'like',
            'username' => 'like',
            'extension' => 'like',
        ];

        foreach ($filterMap as $field => $type) {
            if (!empty($filters[$field])) {
                $query->where($field, 'LIKE', "%{$filters[$field]}%");
            }
        }

        if (!empty($filters['role_id_name'])) {
            $query->whereHas(
                'role',
                fn($q) =>
                $q->where('name', 'LIKE', "%{$filters['role_id_name']}%")
            );
        }

        if (!empty($filters['location_ids_name'])) {
            $query->whereHas(
                'locations',
                fn($q) =>
                $q->where('name', 'LIKE', "%{$filters['location_ids_name']}%")
            );
        }

        if (!empty($filters['violation_type_id_name'])) {
            $query->where(
                fn($q) =>
                collect((array) $filters['violation_type_id_name'])
                    ->each(fn($id) => $q->orWhereJsonContains('violation_type_ids', (int) $id))
            );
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

            Log::info('Creating user with params:', $reqParams);

            // password hash (IMPORTANT)
            if (!empty($reqParams['password'])) {
                $reqParams['password'] = bcrypt($reqParams['password']);
            }

            $model = $this->modelClass::create($reqParams);

            $this->applyAfterCreate($reqParams, $model, $validator);

            return $this->sendOk([
                self::getModelClassSnakeCase($model) => $model->fresh()
            ]);

        } catch (Throwable $e) {
            Log::error($e);
            return $this->sendInternalServerError($e);
        }
    }


    /* public function find(Request $request, $id)
    {
        try {
            $response = [];
            // 1️⃣ Fetch user
            $user = $this->modelClass::find($id);
            if (!$user) {
                return $this->sendBadRequest(['id' => 'Record does not exist']);
            }
            // 2️⃣ Apply filters if any
            $user = $this->applyFindFilterBeforeReturn($request, $id, $user);
            // 3️⃣ Fetch permissions based on role_id
            $permissions = [];
            if ($user->role_id) {
                $permissions = DB::table('role_permissions')
                    ->join('features', 'role_permissions.feature_id', '=', 'features.id')
                    ->join('feature_operations', 'role_permissions.operation_id', '=', 'feature_operations.id')
                    ->where('role_permissions.role_id', $user->role_id)
                    ->select(
                        'features.id as feature_id',
                        'features.name as feature_name',
                        DB::raw('GROUP_CONCAT(DISTINCT feature_operations.id) as operation_ids'),
                        DB::raw('GROUP_CONCAT(DISTINCT feature_operations.name) as operation_names')
                    )
                    ->groupBy('features.id', 'features.name')
                    ->get()
                    ->map(function ($item) {
                        $operationIds = array_map('intval', explode(',', $item->operation_ids));
                        $operationNames = explode(',', $item->operation_names);
                        $operationIdsName = [];
                        foreach ($operationIds as $index => $opId) {
                            $operationIdsName[] = [
                                'id' => $opId,
                                'name' => $operationNames[$index] ?? null
                            ];
                        }
                        return [
                            'feature_id' => (int) $item->feature_id,
                            'feature_name' => $item->feature_name,
                            'operation_ids' => $operationIds,
                            'operation_ids_name' => $operationIdsName
                        ];
                    })
                    ->toArray();
            }
            // 4️⃣ Decode feature_ids_name (from string to array)
            $decodedFeatureIdsName = json_decode($user->feature_ids_name ?? '[]', true) ?? [];
            // 5️⃣ Overwrite with decoded version
            $user->feature_ids_name = $decodedFeatureIdsName;
            $user->permissions = $permissions;
            // 6️⃣ Return response
            // $response[self::getModelClassSnakeCase($user)] = $user;
            $response['user'] = $user;
            return $this->sendOk($response);
        } catch (Throwable $e) {
            Log::error($e);
            return $this->sendInternalServerError($e);
        }
    } */
    /* public function assignPermission(Request $request, $user_id)
    {
        $authUser = Auth::user();
        // ✅ Only Super Admin can assign
        if ($authUser->role_id !== 5) {
            return response()->json([
                'status' => false,
                'message' => 'Access denied: Only Super Admin can assign permissions'
            ], 403);
        }
        // ✅ Validation
        $validated = $request->validate([
            'feature_ids' => 'required|array|min:1',
            'feature_ids.*' => 'exists:features,id',
            'operation_ids' => 'required|array|min:1',
            'operation_ids.*' => 'exists:feature_operations,id',
        ]);
        // ✅ Get User
        $user = User::findOrFail($user_id);
        // ✅ Fetch features & operations
        $features = Feature::whereIn('id', $validated['feature_ids'])->get(['id', 'name']);
        $operations = FeatureOperation::whereIn('id', $validated['operation_ids'])->get(['id', 'name']);
        // ✅ Sync features to pivot table (user_features)
        $user->features()->sync($validated['feature_ids']);
        // ✅ Store extra info (optional - if you want to store JSON summary in users table)
        $user->update([
            'feature_ids' => json_encode($validated['feature_ids']),
            'feature_ids_name' => $features->toJson(),
            'operation_ids' => json_encode($validated['operation_ids']),
            'operation_ids_name' => $operations->toJson(),
        ]);
        return response()->json([
            'status' => true,
            'message' => 'Permissions assigned successfully',
            'data' => [
                'user' => $user->load('features'),
                'features' => $features,
                'operations' => $operations
            ]
        ]);
    } */
    public function find(Request $request, $id)
    {
        try {
            Log::info('User find API called', [
                'user_id' => $id,
                'query_params' => $request->query(),
            ]);
            $user = $this->modelClass::find($id);
            if (!$user) {
                Log::warning('User find failed: Record does not exist', [
                    'user_id' => $id
                ]);

                return $this->sendBadRequest(['id' => 'Record does not exist']);
            }
            Log::info('User record found', [
                'user_id' => $user->id,
                'role_id' => $user->role_id,
            ]);
            $user = $this->applyFindFilterBeforeReturn($request, $id, $user);
            Log::info("user...applyFindFilterBeforeReturn");
            Log::info($user);
            $permissions = [];
            if ($user->role_id) {
                Log::info('Fetching role-based permissions', [
                    'user_id' => $user->id,
                    'role_id' => $user->role_id,
                ]);
                $permissions = DB::table('role_permissions')
                    ->join('features', 'role_permissions.feature_id', '=', 'features.id')
                    ->join('feature_operations', 'role_permissions.operation_id', '=', 'feature_operations.id')
                    ->where('role_permissions.role_id', $user->role_id)
                    ->select(
                        'features.id as feature_id',
                        'features.name as feature_name',
                        DB::raw('GROUP_CONCAT(DISTINCT feature_operations.id) as operation_ids'),
                        DB::raw('GROUP_CONCAT(DISTINCT feature_operations.name) as operation_names')
                    )
                    ->groupBy('features.id', 'features.name')
                    ->get()
                    ->map(function ($item) {
                        $operationIds = array_map('intval', explode(',', $item->operation_ids));
                        $operationNames = explode(',', $item->operation_names);
                        return [
                            'feature_id' => (int) $item->feature_id,
                            'feature_name' => $item->feature_name,
                            'operation_ids' => $operationIds,
                            'operation_ids_name' => collect($operationIds)->map(fn($id, $i) => [
                                'id' => $id,
                                'name' => $operationNames[$i] ?? null,
                            ])->toArray(),
                        ];
                    })
                    ->toArray();
                Log::info('Role-based permissions fetched', [
                    'user_id' => $user->id,
                    'permission_count' => count($permissions),
                ]);
            } else {
                Log::info('User has no role_id, skipping role permissions', [
                    'user_id' => $user->id,
                ]);
            }
            if (is_string($user->feature_ids_name)) {
                Log::debug('Decoding feature_ids_name from string', [
                    'user_id' => $user->id,
                ]);
                $user->feature_ids_name = json_decode($user->feature_ids_name, true) ?? [];
                $user->permsissions = $user->feature_ids_name;
            } elseif (is_array($user->feature_ids_name)) {
                Log::debug('feature_ids_name already in array format', [
                    'user_id' => $user->id,
                ]);
                $user->feature_ids_name = $user->feature_ids_name;
            } else {
                Log::warning('feature_ids_name has unexpected type, resetting', [
                    'user_id' => $user->id,
                    'type' => gettype($user->feature_ids_name),
                ]);
                $user->feature_ids_name = [];
            }
            $user->permissions = $user->feature_ids_name;
            Log::info('User find API success response prepared', [
                'user_id' => $user->id,
            ]);
            return $this->sendOk(['user' => $user]);
        } catch (Throwable $e) {
            Log::critical('User find API crashed', [
                'user_id' => $id,
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);
            return $this->sendInternalServerError($e);
        }
    }

    /**
     * store user list by store owner
     *
     * @return \Illuminate\Http\Response
     */
    public function list(Request $request)
    {
        try {
            $page = 1;
            $page_size = 500;
            $filters = [];
            $select = ['*'];
            $sort_by = [['field' => 'id', 'order' => 'desc']];
            extract(CommonHelper::filterEmptyValues($request->all()));
            if ($page_size < 0 || $page_size > BaseController::$MAX_PAGE_SIZE) {
                $page_size = BaseController::$MAX_PAGE_SIZE;
            }
            // build query
            // $query = $this->modelClass::query();
            $query = $this->modelClass::whereIn('user_type_id', [
                \App\Enums\UserTypeId::CITIZEN_PORTAL_APP_USER,
                \App\Enums\UserTypeId::CITIZEN_PORTAL_GUEST_USER,
                \App\Enums\UserTypeId::CITIZEN_PORTAL_SUPER_ADMIN,
                \App\Enums\UserTypeId::CITIZEN_PORTAL_ADMIN,
                \App\Enums\UserTypeId::CITIZEN_PORTAL_OPERATOR,
                \App\Enums\UserTypeId::CITIZEN_PORTAL_ADMIN_VIEW_ONLY
            ]);
            $this->applyListFilter($query, $filters);
            $response = $this->buildQueryResponse($query, $request, $select, $page, $page_size, $sort_by);
        } catch (Throwable $e) {
            Log::error($e);
            return $this->sendInternalServerError($e);
        }
        return $this->sendOk($response);
    }
    public function assignPermission(Request $request, $user_id)
    {
        try {
            Log::info('Assign Permission API called', [
                'requested_by' => Auth::id(),
                'target_user' => $user_id,
                'payload' => $request->all()
            ]);
            $authUser = Auth::user();
            if ($authUser->role_id !== 5) {
                Log::warning('Access denied: Non-superadmin tried assigning permissions', [
                    'user_id' => $authUser->id,
                    'role_id' => $authUser->role_id
                ]);
                return response()->json([
                    'status' => false,
                    'message' => 'Access denied: Only Super Admin can assign permissions'
                ], 403);
            }
            $validated = $request->validate([
                'permissions' => 'required|array|min:1',
                'permissions.*.feature_id' => 'required|exists:features,id',
                'permissions.*.operation_ids' => 'required|array|min:1',
                'permissions.*.operation_ids.*' => 'exists:feature_operations,id',
                'can_view_as_po' => 'sometimes|boolean',
            ]);
            $user = User::findOrFail($user_id);
            $featureData = [];
            $featureIds = [];
            foreach ($validated['permissions'] as $permission) {
                $feature = DB::table('features')
                    ->where('id', $permission['feature_id'])
                    ->select('id', 'name')
                    ->first();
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
            $user->update([
                // 'feature_ids' => json_encode($featureIds),
                // 'feature_ids_name' => json_encode($featureData),
                'feature_ids' => $featureIds,
                'feature_ids_name' => $featureData,
                'can_view_as_po' => $validated['can_view_as_po'] ?? $user->can_view_as_po,
                'updated_at' => now()
            ]);
            $updatedUser = User::find($user->id);
            // Decode only if JSON strings (not arrays)
            $jsonFields = [
                'feature_ids',
                'feature_ids_name',
                'operation_ids',
                'operation_ids_name',
                'location_ids',
                'location_ids_name',
                'violation_type_ids',
                'violation_type_id_name'
            ];
            foreach ($jsonFields as $field) {
                if (!empty($updatedUser->$field) && is_string($updatedUser->$field)) {
                    $updatedUser->$field = json_decode($updatedUser->$field);
                }
            }
            $updatedUser->permissions = $updatedUser->feature_ids_name;
            $role = DB::table('roles')->where('id', $updatedUser->role_id)->first();
            $updatedUser->role_id_name = $role->name ?? null;
            $updatedUser->can_view_as_po = (bool) $updatedUser->can_view_as_po;
            return response()->json([
                'user' => $updatedUser
            ], 200);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'status' => false,
                'message' => 'Validation error',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            Log::error('Unexpected error while assigning permissions', [
                'error_message' => $e->getMessage(),
                'line' => $e->getLine(),
                'file' => $e->getFile(),
                'requested_by' => Auth::id(),
            ]);
            return response()->json([
                'status' => false,
                'message' => 'An unexpected error occurred. Please try again later.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
    public function createPing(Request $request)
    {
        try {
            // Log incoming request data
            Log::info('Ping request received', $request->all());
            // Validate input
            $validatedData = $request->validate([
                'receiver_user_id' => 'required|exists:users,id',
            ]);
            // Get authenticated user
            $sender = Auth::user();
            if (!$sender) {
                return response()->json([
                    'error' => 'Unauthorized access'
                ], Response::HTTP_UNAUTHORIZED);
            }
            // Find receiver
            $receiver = User::find($validatedData['receiver_user_id']);
            if (!$receiver) {
                return response()->json([
                    'error' => 'Receiver not found'
                ], Response::HTTP_NOT_FOUND);
            }
            // Check receiver status
            if ((int) $receiver->ws_is_active !== 1) {
                return response()->json([
                    'error' => 'You cannot send Ping, User is offline'
                ], Response::HTTP_BAD_REQUEST);
            }
            Log::info('Receiver and Sender identified', [
                'receiver' => $receiver->id,
                'sender' => $sender->id,
            ]);
            // Create Ping
            $ping = UserPingAlerts::create([
                'receiver_user_id' => $receiver->id,
                'receiver_user_id_name' => $receiver->full_name,
                'sender_user_id' => $sender->id,
                'sender_user_id_name' => $sender->full_name,
            ]);
            if ($ping) {
                WebSocketClientHelper::notifyUserPing($ping);
                Log::info('Ping created successfully', ['ping_id' => $ping->id]);
            }
            return response()->json([
                'message' => 'Ping sent successfully',
                'data' => $ping
            ], Response::HTTP_OK);
        } catch (ValidationException $e) {
            Log::warning('Validation failed for Ping', ['errors' => $e->errors()]);
            return response()->json([
                'error' => $e->errors()
            ], Response::HTTP_UNPROCESSABLE_ENTITY);
        } catch (Throwable $e) {
            Log::error('Ping creation failed', ['exception' => $e]);
            return response()->json([
                'error' => 'Internal Server Error'
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
}
