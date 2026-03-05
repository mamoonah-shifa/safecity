<?php

namespace App\Models;

use App\Models\LookupViolationType;
use App\Models\Location;
use App\Models\ViolationChallan;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Vehicle extends Model
{
    protected $table = 'violations';

    protected $fillable = [
        'alert_type_id',
        'high_alert',
        'location_id',
        'location_id_name',
        'location_lat',
        'location_long',
        'camera_id',
        'camera_id_name',
        'cad_event_receive_dt',
        // 'violations_detected',
        'anpr_snapped_dt',
        'anpr_reference_location_id',
        'anpr_reference_camera_id',
        'anpr_vehicle_speed',
        'anpr_vehicle_numplate',
        'anpr_vehicle_type',
        'anpr_vehicle_color',
        'anpr_vehicle_manufacturer',
        'anpr_vehicle_model',
        'anpr_violation_details',
        'anpr_snapped_photo_path',
        'anpr_numplate_photo_path',
        'anpr_video_url',
        'ex_book_number',
        'ex_registration_date',
        'ex_latest_tax_paid',
        'ex_chassis_number',
        'ex_manufacturer_name',
        'ex_engine_number',
        'ex_model_year',
        'ex_color',
        'ex_anpr_vehicle_type',
        'ex_owner_name',
        'ex_owner_address',
        'ex_owner_mobile_number',
        'ex_owner_type',
        'ex_cplc_status',
        'cro_id',
        'cro_criminal_name',
        'cro_similarity',
        'cro_snapped_photo_path',
        'cro_reference_photo_path',
        'cro_age',
        'cro_gender',
        'avlc_crime',
        'avlc_status',
        'avlc_fir_num',
        'avlc_fir_date',
        'avlc_police_station',
        'avlc_registration_num',
        'violation_ids',
        'violation_ids_name',
        'violations_count',
        // 'violation_details',
        'latest_action_id',
        'latest_action_id_name',
        'latest_action_remarks',
        'latest_action_medias',
        'latest_action_user_id',
        'latest_action_user_id_name',
        'latest_action_dt',
        'latest_ack_user_id',
        'latest_ack_user_id_name',
        'latest_ack_dt',
        'latest_reviewed_by_user_id',
        'latest_reviewed_by_user_id_name',
        'latest_reviewed_datetime',
        'is_reviewed',
        'vehicle_action_count',
        'vehicle_ack_count',
        'vehicle_missed_count',
        'missed_location_ids',
        'forward_location_ids',
        'violation_category_ids',
        'anpr_snapped_photo_path_origin',
        'anpr_numplate_photo_path_origin',
        'cro_snapped_photo_path_origin',
        'cro_reference_photo_path_origin',
        'feed_data',
        'created_at',
        'updated_at'
    ];

    protected $hidden = [];

    protected $casts = [
        'violation_ids' => 'array',
        'violation_ids_name' => 'array',
        'latest_action_medias' => 'array',
        'missed_location_ids' => 'array',
        'forward_location_ids' => 'array',
        'violation_category_ids' => 'array',
        'action_dt' => 'datetime',
        'avlc_fir_date' => 'date',
        'location_lat' => 'decimal:8',
        'location_long' => 'decimal:8',
    ];

    protected $dates = [
        'created_at',
        'updated_at'
    ];

    public $timestamps = true;

    public function violations(): BelongsToMany
    {
        return $this->belongsToMany(LookupViolationType::class, 'vehicle_violation', 'violation_id', 'violation_type_id');
    }

    public function missedLocationAlert(): BelongsToMany
    {
        return $this->belongsToMany(Location::class, 'vehicle_missed_location', 'violation_id', 'location_id');
    }

    public function challans()
    {
        return $this->hasMany(ViolationChallan::class, 'vehicle_id', 'id');
    }

    public function actions()
    {
        return $this->hasMany(
            VehicleViolationAction::class,
            'vehicle_violation_id'
        );
    }
}
