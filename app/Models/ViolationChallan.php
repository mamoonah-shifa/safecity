<?php

namespace App\Models;

use App\Enums\ChallanPaymentStatus;
use App\Models\LookupViolationType;
use App\Models\Vehicle;
use Illuminate\Database\Eloquent\Model;

class ViolationChallan extends Model
{

    protected $table = 'violation_challans';
    public $timestamps = true;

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
        'challan_issued_by',
        'challan_number',
        'challan_status',
        'challan_amount',
        'challan_fine',
        'challan_discount',
        'challan_paid_amount',
        'challan_due_amount',
        'challan_payment_method',
        'challan_payment_reference',
        'challan_payment_date',
        'challan_payment_receipt',
        'anpr_snapped_dt',
        'vehicle_id',
        'location_id',
        'location_id_name',
        'reference_location_id',
        'anpr_vehicle_numplate',
        'anpr_vehicle_type',
        'chasis_no',
        'anpr_vehicle_model',
        'vehicle_engine_no',
        'vehicle_make',
        'vehicle_manufacture',
        'anpr_vehicle_speed',
        'anpr_vehicle_color',
        'vehicle_owner_name',
        'vehicle_owner_address',
        'vehicle_owner_cnic',
        'vehicle_owner_mobile',
        'vehicle_owner_email',
        'vehicle_owner_city',
        'vehicle_owner_state',
        'vehicle_owner_country',
        'violations_count',
        'full_image_path',
        'ex_cplc_status',
        'violations',
        'tracs',
        'psid',
        'black_points',
        'License',
        'issue_date',
        'due_date',
        'anpr_snapped_photo_path',
        'anpr_numplate_photo_path',
        'anpr_snapped_photo_path_origin',
        'anpr_numplate_photo_path_origin',
        'challan_stage_info',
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
        'violations' => 'array',
        'challan_stage_info' => 'array',
        'anpr_snapped_dt' => 'datetime',
        'issue_date' => 'datetime',
        'due_date' => 'datetime'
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
    // Scopes...

    // Functions ...

    // Relations ...

    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class, 'vehicle_id', 'id');
    }

    public function violations()
    {
        return $this->belongsToMany(LookupViolationType::class, 'violation_challan_violation', 'violation_challan_id', 'violation_id');
    }
}
