<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;



/**
 * Class UserLogin.
 *
 * @package namespace App\Models;
 */
class UserLogin extends Model
{

    protected $table = 'user_logins';
    public $timestamps = false;
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'user_id',
        'location_id',
        'full_name',
        'login_dt',
        'location_id',
        'location_id_name',
        'is_in'
    ];

    /**
     * The attributes that should be casted to native types.
     *
     * @var array
     */
    protected $casts = [
        'login_dt' => 'datetime',
    ];
}
