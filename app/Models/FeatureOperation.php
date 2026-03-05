<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FeatureOperation extends Model
{
    protected $table = 'feature_operations';
    public $timestamps = false;

    /**
     * @var array
     */
    protected $fillable = [
        'name'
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
        'name' => 'string',
    ];

    /**
     * The attributes that should be appends in response.
     *
     * @var array
     */
    protected $appends = [
    ];

    public function permissions()
    {
        return $this->hasMany(RolePermission::class, 'operation_id');
    }
}
