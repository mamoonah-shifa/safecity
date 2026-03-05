<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;



/**
 * Class UserLocation.
 *
 * @package namespace App\Models;
 */
class UserLocation extends Model
{

    protected $table = 'user_location';
    public $timestamps = false;
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'user_id',
        'location_id'
    ];

}
