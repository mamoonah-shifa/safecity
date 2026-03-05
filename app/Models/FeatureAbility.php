<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FeatureAbility extends Model
{
    protected $table = 'feature_abilities';
    public $timestamps = false;
    /**
     * @var array
     */
    protected $fillable = [
        'feature_id',
        'feature_action_id',
        'ability_tag'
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
        'feature_id' => 'int',
        'feature_action_id' => 'int',
        'ability_tag' => 'string',
    ];

    /**
     * The attributes that should be appends in response.
     *
     * @var array
     */
    protected $appends = [
    ];

}
