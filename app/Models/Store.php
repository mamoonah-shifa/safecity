<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Twilio\Domain;

/**
 * Class Store
 * 
 * @property int $id
 * @property string $tenant_id
 * @property int $user_id
 * @property string $name
 * @property string $dba
 * @property int $business_type_id
 * @property string|null $business_type_id_name
 * @property string|null $business_phone
 * @property string|null $business_email
 * @property string|null $business_address_line1
 * @property int $business_country_id
 * @property string|null $business_country_id_name
 * @property int $business_state_id
 * @property string|null $business_state_id_name
 * @property int $business_city_id
 * @property string|null $business_city_id_name
 * @property string|null $business_zip_code
 * @property string|null $store_logo_path
 * @property Carbon|null $monday_start_time
 * @property Carbon|null $monday_end_time
 * @property Carbon|null $tuesday_start_time
 * @property Carbon|null $tuesday_end_time
 * @property Carbon|null $wednesday_start_time
 * @property Carbon|null $wednesday_end_time
 * @property Carbon|null $thursday_start_time
 * @property Carbon|null $thursday_end_time
 * @property Carbon|null $friday_start_time
 * @property Carbon|null $friday_end_time
 * @property Carbon|null $saturday_start_time
 * @property Carbon|null $saturday_end_time
 * @property Carbon|null $sunday_start_time
 * @property Carbon|null $sunday_end_time
 * @property int $timezone_id
 * @property string|null $timezone_id_utc
 * @property string|null $timezone_id_name
 * @property bool|null $is_active
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 *
 * @package App\Models
 */
class Store extends Model
{
	protected $table = 'stores';



	protected $fillable = [
		'tenant_id',
		'user_id',
		'name',
		'dba',
		'business_type_id',
		'business_type_id_name',
		'business_phone',
		'business_email',
		'business_address_line1',
		'business_country_id',
		'business_country_id_name',
		'business_state_id',
		'business_state_id_name',
		'business_city_id',
		'business_city_id_name',
		'business_zip_code',
		'store_logo_path',
		'monday_start_time',
		'monday_end_time',
		'tuesday_start_time',
		'tuesday_end_time',
		'wednesday_start_time',
		'wednesday_end_time',
		'thursday_start_time',
		'thursday_end_time',
		'friday_start_time',
		'friday_end_time',
		'saturday_start_time',
		'saturday_end_time',
		'sunday_start_time',
		'sunday_end_time',
		'timezone_id',
		'timezone_id_utc',
		'timezone_id_name',
		'is_active'
	];

	protected $casts = [
		'user_id' => 'int',
		'business_type_id' => 'int',
		'business_country_id' => 'int',
		'business_state_id' => 'int',
		'business_city_id' => 'int',
		'monday_start_time' => 'datetime',
		'monday_end_time' => 'datetime',
		'tuesday_start_time' => 'datetime',
		'tuesday_end_time' => 'datetime',
		'wednesday_start_time' => 'datetime',
		'wednesday_end_time' => 'datetime',
		'thursday_start_time' => 'datetime',
		'thursday_end_time' => 'datetime',
		'friday_start_time' => 'datetime',
		'friday_end_time' => 'datetime',
		'saturday_start_time' => 'datetime',
		'saturday_end_time' => 'datetime',
		'sunday_start_time' => 'datetime',
		'sunday_end_time' => 'datetime',
		'timezone_id' => 'int',
		'is_active' => 'bool'
	];

	/**
	 * The attributes that should be appends in response.
	 *
	 * @var array
	 */
	protected $appends = [
		'store_logo_url'
	];

	public function storeDomains()
	{
		return $this->hasMany(Domain::class, 'tenant_id', 'tenant_id');
	}

	public function posTerminals()
	{
		return $this->hasMany(CentralPosTerminal::class, 'tenant_id', 'tenant_id');
	}

	/**
	 * return store logo url.
	 */
	public function getStoreLogoUrlAttribute()
	{
		return empty($this->store_logo_path) ? null : url(Storage::url($this->store_logo_path));
	}
}
