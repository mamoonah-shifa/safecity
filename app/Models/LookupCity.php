<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class LookupCity.
 *
 * @package namespace App\Models;
 * @property string  $name
 * @property int     $country_id
 * @property string  $country_id_name
 * @property int     $state_id
 * @property string  $state_id_name
 * @property int     $district_id
 * @property string  $district_id_name
 * @property string  $status
 * @property int     $created_at
 * @property int     $updated_at
 */

class LookupCity extends Model
{

    /**
     * The database table used by the model.
     *
     * @var string
     */
    protected $table = 'lookup_cities';

    /**
     * The primary key for the model.
     *
     * @var string
     */
    protected $primaryKey = 'id';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name',
        'country_id',
        'country_id_name',
        'state_id',
        'state_id_name',
        'district_id',
        'district_id_name',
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
        'country_id' => 'integer',
        'country_id_name' => 'string',
        'state_id' => 'integer',
        'state_id_name' => 'string',
        'district_id' => 'integer',
        'district_id_name' => 'string',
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
    public $timestamps = true;

    // Scopes...

    // Functions ...

    // Relations ...
}
