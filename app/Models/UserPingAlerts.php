<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;



/**
 * @property string   $receiver_user_id_name
 * @property string   $sender_user_id_name
 * @property DateTime $ping_ack_datetime
 * @property int      $created_at
 * @property int      $receiver_user_id
 * @property int      $updated_at
 */
class UserPingAlerts extends Model
{
    /**
     * The database table used by the model.
     *
     * @var string
     */
    protected $table = 'user_ping_alerts';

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
        'receiver_user_id',
        'receiver_user_id_name',
        'sender_user_id',
        'sender_user_id_name',
        'ping_ack_datetime',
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
        'receiver_user_id_name' => 'string',
        'sender_user_id_name' => 'string',
        'ping_ack_datetime' => 'datetime',
        'created_at' => 'date',
        'updated_at' => 'date'
    ];

    /**
     * The attributes that should be mutated to dates.
     *
     * @var array
     */
    protected $dates = [
        'ping_ack_datetime',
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
