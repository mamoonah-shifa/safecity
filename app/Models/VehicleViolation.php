<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;



/**
 * Class VehicleViolation.
 *
 * @package namespace App\Models;
 */
class VehicleViolation extends Model
{

    protected $table = 'vehicle_violation';
    public $timestamps = false;
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'violation_id',
        'violation_type_id',
    ];

}
