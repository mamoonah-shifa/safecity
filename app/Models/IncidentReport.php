<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IncidentReport extends Model
{
    /**
     * The database table used by the model.
     *
     * @var string
     */
    protected $table = 'incident_reports';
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
        'incident_number',
        'incident_title',
        'incident_description',
        'incident_datetime',
        'reported_at',
        'latitude',
        'longitude',
        'address_description',
        'nearest_landmark',
        'source',
        'incident_status',
        'severity',
        'priority',
        'reported_by_user_id',
        'guest_token',
        'created_by_operator_id',
        'created_by_operator_id_name',
        'is_anonymous',
        'reporter_full_name',
        'reporter_dial_code',
        'reporter_contact_number',
        'reporter_gender',
        'reporter_age',
        'reporter_height',
        'location_verified',
        'location_verified_at',
        'verified_latitude',
        'verified_longitude',
        'verified_by_user_id',
        'verified_by_user_id_name',
        'reporter_verified',
        'reporter_verified_at',
        'verification_notes',
        'sla_response_time',
        'first_response_at',
        'resolution_time',
        'is_duplicate',
        'duplicate_of_incident_id',
        'is_false_report',
        'media_path',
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
        'is_anonymous' => 'boolean',
        'location_verified' => 'boolean',
        'reporter_verified' => 'boolean',
        'latitude' => 'float',
        'longitude' => 'float',
        'incident_datetime' => 'datetime',
        'reported_at' => 'datetime',
        'location_verified_at' => 'datetime',
        'reporter_verified_at' => 'datetime',
    ];

    /**
     * The attributes that should be appends in response.
     *
     * @var array
     */
    protected $appends = [
        'media_url',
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

    /**
     * Return url for image
     *
     */
    public function getMediaUrlAttribute()
    {
        return empty($this->media_path) ? null : asset('storage/' . $this->media_path);
    }

    public function dispatches()
    {
        return $this->hasMany(IncidentDispatch::class, 'incident_id');
    }

    public function timelines()
    {
        return $this->hasMany(IncidentTimeline::class, 'incident_id');
    }

    public function reporter()
    {
        return $this->belongsTo(User::class, 'reported_by_user_id');
    }

    public function media()
    {
        return $this->hasMany(IncidentMedia::class, 'incident_id');
    }

    public function operator()
    {
        return $this->belongsTo(User::class, 'created_by_operator_id');
    }

    public function verifier()
    {
        return $this->belongsTo(User::class, 'verified_by_user_id');
    }

    public function duplicateOf()
    {
        return $this->belongsTo(self::class, 'duplicate_of_incident_id');
    }
}
