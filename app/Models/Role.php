<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Role
 * 
 * @property int $id
 * @property string $name
 * @property bool|null $is_active
 *
 * @package App\Models
 */
class Role extends Model
{
	protected $table = 'roles';
	public $timestamps = false;

	protected $casts = [
		'is_active' => 'bool',
		'can_view_as_po' => 'bool',
		'feature_ids' => 'array',
		'feature_ids_name' => 'array',
		'violation_ids' => 'array',
		'violation_ids_name' => 'array',
	];

	protected $fillable = [
		'name',
		'feature_ids',
		'feature_ids_name',
		'violation_ids',
		'violation_ids_name',
		'can_view_as_po',
		'is_active',
		'icon_id',
		'icon_path',
	];
	public function permissions()
	{
		return $this->hasMany(RolePermission::class, 'role_id');
	}

	public function users()
	{
		return $this->hasMany(User::class, 'role_id');
	}

	public function icon()
	{
		return $this->belongsTo(LookupUserIcon::class, 'icon_id');
	}
}
