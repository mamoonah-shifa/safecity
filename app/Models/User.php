<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use App\Models\Location;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Stancl\Tenancy\Contracts\SyncMaster;
use Stancl\Tenancy\Database\Concerns\CentralConnection;
use Stancl\Tenancy\Database\Concerns\ResourceSyncing;
use Stancl\Tenancy\Database\Models\TenantPivot;
use Laravel\Sanctum\HasApiTokens;


/**
 * Class User
 * 
 * @property int $id
 * @property string|null $global_id
 * @property int $user_type_id
 * @property string $username
 * @property string $full_name
 * @property string $email
 * @property string $password
 * @property string|null $remember_token
 * @property string|null $dial_code
 * @property string|null $mobile_number
 * @property string|null $profile_photo_path
 * @property bool|null $mobile_otp_verified
 * @property bool|null $email_otp_verified
 * @property Carbon|null $email_verified_at
 * @property string|null $email_otp_code
 * @property string|null $mobile_otp_code
 * @property string|null $address
 * @property bool|null $is_active
 * @property bool|null $is_block
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 *
 * @package App\Models
 */
class User extends Authenticatable
{
	// Note that we force the central connection on this model
	use HasApiTokens;

	protected $guarded = [];
	public $timestamps = true;
	public $table = 'users';

	protected $casts = [
		'user_type_id' => 'int',
		'mobile_otp_verified' => 'bool',
		'email_otp_verified' => 'bool',
		'email_verified_at' => 'datetime',
		'is_active' => 'bool',
		'is_block' => 'bool',
		'reset_code' => 'string',
		'role_id' => 'integer',
		'email_otp_code' => 'integer',
		'location_ids' => 'json',
		'shift_start_time' => 'string',
		'shift_end_time' => 'string',
		'last_login' => 'datetime',
		'last_logout' => 'datetime',
		'latitude' => 'float',
		'longitude' => 'float',
		'ws_is_active' => 'boolean',
		'ws_connection_on' => 'datetime',
		'ping_ack_datetime' => 'datetime',
		'violation_type_ids' => 'array',
		'violation_type_id_name' => 'array',
		'feature_ids' => 'array',
		'feature_ids_name' => 'array',
		'operation_ids' => 'array',
		'operation_ids_name' => 'array',
		'can_view_as_po' => 'boolean',
	];

	protected $hidden = [
		'password',
		'remember_token',
		'role',
		'locations'
	];

	protected $fillable = [
		'global_id',
		'user_type_id',
		'username',
		'full_name',
		'email',
		'password',
		'remember_token',
		'dial_code',
		'mobile_number',
		'cnic',
		'profile_photo_path',
		'mobile_otp_verified',
		'email_otp_verified',
		'email_verified_at',
		'email_otp_code',
		'mobile_otp_code',
		'address',
		'status',
		'role_id',
		'role_id_name',
		'icon_path',
		'location_ids',
		'shift_start_time',
		'shift_end_time',
		'last_login',
		'last_logout',
		'latitude',
		'longitude',
		'extension',
		'ws_is_active',
		'ws_connection_on',
		'ws_connection_off',
		'ws_connection_start_time',
		'ws_connection_end_time',
		'ping_ack_datetime',
		'violation_type_ids',
		'violation_type_id_name',
		'feature_ids',
		'feature_ids_name',
		'operation_ids',
		'operation_ids_name',
		'can_view_as_po',
		'posting_id',
		'posting_id_name',
		'unit_id',
		'unit_id_name',
		'district_id',
		'district_id_name',
	];


	public function getGlobalIdentifierKey()
	{
		return $this->getAttribute($this->getGlobalIdentifierKeyName());
	}

	public function getGlobalIdentifierKeyName(): string
	{
		return 'global_id';
	}


	/**
	 * The attributes that should be appends in response.
	 *
	 * @var array
	 */
	protected $appends = [
		'profile_photo_url',
		'role_id_name',
		'location_ids_name',
		'violation_type_id_name'
	];
	public function getFeatureIdsAttribute($value)
	{
		if (is_string($value)) {
			$decoded = json_decode($value, true);
			return $decoded ?: [];
		}
		return $value ?? [];
	}

	public function getFeatureIdsNameAttribute($value)
	{
		if (is_string($value)) {
			$decoded = json_decode($value, true);
			return $decoded ?: [];
		}
		return $value ?? [];
	}

	/**
	 * Return url for image
	 *
	 */
	public function getProfilePhotoUrlAttribute()
	{
		return empty($this->profile_photo_path) ? null : asset('storage/' . $this->profile_photo_path);
	}

	/**
	 * The roles that belong to the user.
	 */
	public function role()
	{
		return $this->belongsTo(Role::class, 'role_id');
	}

	public function features()
	{
		return $this->belongsToMany(Feature::class, 'user_features', 'user_id', 'feature_id');
	}
	public function featurePermissions()
	{
		return $this->hasMany(UserFeaturePermissions::class);
	}

	// CITIZEN PORTAL APP USER SCOPE
	public function scopeCitizen($query)
	{
		return $query->where('user_type_id', 6);
	}

	// SAFE CITY APP USER SCOPE
	public function scopeSafeCity($query)
	{
		return $query->whereIn('user_type_id', [1, 2]);
	}


	// ✅ Check if user has permission for a specific feature & operation
	/* public function canAccess($featureName, $operationName)
	{
		$role = $this->role()->with('permissions.feature', 'permissions.operation')->first();

		if (!$role) {
			return false;
		}

		return $role->permissions->contains(function ($permission) use ($featureName, $operationName) {
			return strtolower($permission->feature->name) === strtolower($featureName)
				&& strtolower($permission->operation->name) === strtolower($operationName);
		});
	} */
	/* public function canAccess($featureName, $operationName)
	{
		return $this->role
			->permissions()
			->whereHas('feature', fn($q) => $q->where('name', $featureName))
			->whereHas('operation', fn($q) => $q->where('name', $operationName))
			->exists();
	} */
	public function canAccess($featureName, $operationName): bool
	{
		return DB::table('role_permissions')
			->join('features', 'role_permissions.feature_id', '=', 'features.id')
			->join('feature_operations', 'role_permissions.operation_id', '=', 'feature_operations.id')
			->where('role_permissions.role_id', $this->role_id)
			->where('features.name', $featureName)
			->where('feature_operations.name', $operationName)
			->exists();
	}

	public function locations()
	{
		return $this->belongsToMany(Location::class, 'user_location', 'user_id', 'location_id');
	}
	public function violations()
	{
		return $this->belongsToMany(Location::class, 'user_violation_type', 'user_id', 'violation_type_id');
	}

	// auto inject role name in response
	public function getRoleIdNameAttribute()
	{
		return $this->role ? $this->role->name : null;
	}

	//inject location id name
	public function getLocationIdsNameAttribute()
	{
		if (empty($this->location_ids) || !is_array($this->location_ids)) {
			return [];
		}

		return Location::select('id', 'name')->whereIn('id', $this->location_ids)->orderBy('name', 'asc')->get()
			->toArray();
	}
	public function getViolationTypeIdNameAttribute()
	{
		if (empty($this->violation_type_ids) || !is_array($this->violation_type_ids)) {
			return [];
		}

		return LookupViolationType::select('id', 'name')->whereIn('id', $this->violation_type_ids)->orderBy('name', 'asc')->get()
			->toArray();
	}


	/**
	 * The stores that belong to the user.
	 */
	public function userStores()
	{
		return $this->belongsToMany(Store::class, UserStore::class, 'user_id', 'store_id');
	}


	/**
	 * The stores that belong to the user.
	 */
	public function userStoreSettings()
	{
		return $this->hasMany(UserStore::class, 'user_id', 'id');
	}
}
