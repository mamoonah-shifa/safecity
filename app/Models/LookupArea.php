<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;



/**
 * @property string  $name
 * @property float   $latitude
 * @property float   $longitude
 * @property int     $district_id
 * @property string  $district_id_name
 * @property int     $city_id
 * @property string  $city_id_name
 * @property string  $status
 * @property int     $created_at
 * @property int     $updated_at
 */
class LookupArea extends Model
{

    /**
     * The database table used by the model.
     *
     * @var string
     */
    protected $table = 'lookup_areas';

    /**
     * The primary key for the model.
     *
     * @var string
     */
    protected $primaryKey = 'id';

    /**
     * Attributes that should be mass-assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name',
        'latitude',
        'longitude',
        'district_id',
        'district_id_name',
        'city_id',
        'city_id_name',
        'status',
        'created_at',
        'updated_at'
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
        'name' => 'string',
        'latitude' => 'double',
        'longitude' => 'double',
        'district_id' => 'integer',
        'district_id_name' => 'string',
        'city_id' => 'integer',
        'city_id_name' => 'string',
        'status' => 'string',
        'created_at' => 'date',
        'updated_at' => 'date'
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
    public $timestamps = false;

    // Scopes...

    // Functions ...

    // Relations ...
}
