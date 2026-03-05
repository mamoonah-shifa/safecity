<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RolePermission extends Model
{
    protected $table = 'role_permissions';
    public $timestamps = false;

    /**
     * @var array
     */
    protected $fillable = [
        'role_id',
        'feature_id',
        'operation_id',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array
     */
    protected $hidden = [
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'role_id' => 'int',
        'feature_id' => 'int',
        'operation_id' => 'int',
    ];

    /**
     * The attributes that should be appends in response.
     *
     * @var array
     */
    protected $appends = [
    ];

    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    public function feature()
    {
        return $this->belongsTo(Feature::class);
    }

    public function operation()
    {
        return $this->belongsTo(FeatureOperation::class, 'operation_id');
    }
}
