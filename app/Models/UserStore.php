<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class UserStore
 * 
 * @property int $id
 * @property int $user_id
 * @property int $owner_user_id
 * @property int $store_id
 * @property string|null $tenant_id
 * @property int|null $role_id
 * @property bool|null $is_active
 *
 * @package App\Models
 */
class UserStore extends Model
{
	protected $table = 'user_store';
	public $timestamps = false;

	protected $fillable = [
		'user_id',
		'owner_user_id',
		'store_id',
		'tenant_id',
		'role_id',
		'is_active'
	];
	protected $casts = [
		'user_id' => 'int',
		'owner_user_id' => 'int',
		'store_id' => 'int',
		'role_id' => 'int',
		'is_active' => 'bool'
	];

	
}
