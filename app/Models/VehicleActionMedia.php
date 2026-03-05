<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;



/**
 * Class VehicleActionMedia.
 *
 * @package namespace App\Models;
 */
class VehicleActionMedia extends Model
{

    protected $table = 'vehicle_action_medias';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'violation_id',
        'media_type_id',
        'media_path',
        'thumb_path'
    ];

    /**
     * The attributes excluded from the model's JSON form.
     *
     * @var array
     */
    protected $hidden = [];

    /**
     * The attributes that should be casted to native types.
     *
     * @var array
     */
    protected $casts = [
        'violation_id' => 'integer',
        'media_type_id' => 'integer',
        'media_path' => 'string',
        'thumb_path' => 'string',
        'updated_at' => 'date',
        'created_at' => 'date',
    ];

    /**
     * The attributes that should be mutated to dates.
     *
     * @var array
     */
    protected $dates = [
        'created_at',
        'updated_at'
    ];

    /**
     * Indicates if the model should be timestamped.
     *
     * @var boolean
     */
    public $timestamps = true;

    // Scopes...

    // Functions ...

}
