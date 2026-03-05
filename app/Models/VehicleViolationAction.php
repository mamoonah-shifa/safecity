<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;



/**
 * Class vehicle_violation_actions.
 *
 * @package namespace App\Models;
 * @property int     $vehicle_violation_id
 * @property int     $violation_action_id
 * @property int     $created_at
 * @property int     $updated_at
 */

class VehicleViolationAction extends Model
{
    /**
     * The database table used by the model.
     *
     * @var string
     */
    protected $table = 'vehicle_violation_actions';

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
        'vehicle_violation_id',
        'violation_action_id',
        'remarks',
        'user_id',
        'user_name',
        'missed_location_ids',
        'action_dt'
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
        'vehicle_violation_id' => 'int',
        'violation_action_id' => 'int',
        'missed_location_ids' => 'array',
        'action_dt' => 'datetime',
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
    public function violation()
    {
        return $this->belongsTo(Vehicle::class, 'vehicle_violation_id');
    }

    public function medias()
    {
        return $this->hasMany(VehicleActionMedia::class, 'violation_id', 'vehicle_violation_id');
    }

    public function action()
    {
        return $this->belongsTo(LookupViolationAction::class, 'violation_action_id');
    }
}
