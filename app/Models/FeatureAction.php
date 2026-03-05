<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FeatureAction extends Model
{
    protected $table = 'feature_actions';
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
}
