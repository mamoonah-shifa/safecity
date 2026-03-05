<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IncidentDispatch extends Model
{
    protected $fillable = [
        'incident_id',
        'respondent_type',
        'respondent_unit_id',
        'respondent_user_id',
        'status',
        'dispatched_at',
        'acknowledged_at',
        'on_site_at',
        'completed_at',
        'dispatch_notes',
        'created_by_user_id',
    ];

    public function incident()
    {
        return $this->belongsTo(IncidentReport::class, 'incident_id');
    }

    public function responder()
    {
        return $this->belongsTo(User::class, 'respondent_user_id');
    }
}

