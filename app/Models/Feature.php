<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Feature extends Model
{
    protected $table = 'features';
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
        return $this->hasMany(RolePermission::class, 'feature_id');
    }
    public function users()
    {
        return $this->belongsToMany(User::class, 'user_features', 'feature_id', 'user_id');
    }
    public function userPermissions()
    {
        return $this->hasMany(UserFeaturePermissions::class);
    }
}
