<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;



/**
 * Class UserLocation.
 *
 * @package namespace App\Models;
 */
class UserViolationType extends Model
{

    protected $table = 'user_violation_type';
    public $timestamps = false;
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'user_id',
        'violation_type_id'
    ];

}
