<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;



/**
 * Class LookupViolationAction.
 *
 * @package namespace App\Models;
 * @property string  $name
 * @property boolean $is_active
 * @property int     $created_at
 * @property int     $updated_at
 */

class LookupViolationAction extends Model
{
    /**
     * The database table used by the model.
     *
     * @var string
     */
    protected $table = 'lookup_violation_actions';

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
        'is_active',
        'violation_detail',
        'remark_mandatory',
        'photo_mandatory',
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
        'violation_detail' => 'string',
        'is_active' => 'boolean',
        'remark_mandatory' => 'boolean',
        'photo_mandatory' => 'boolean',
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

    public function vehicleViolations()
    {
        return $this->hasMany(
            VehicleViolationAction::class,
            'violation_action_id'
        );
    }
}
