<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;



/**
 * Class LocationForward.
 *
 * @package namespace App\Models;
 */
class LocationForward extends Model
{

    /**
     * The database table used by the model.
     *
     * @var string
     */
    protected $table = 'location_forwards';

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
        'location_id',
        'forwarded_location_id',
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
        'location_id' => 'int',
        'forwarded_location_id' => 'int',
    ];

    /**
     * Indicates if the model should be timestamped.
     *
     * @var boolean
     */
    public $timestamps = false;


}
