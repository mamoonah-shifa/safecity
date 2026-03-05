<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IncidentTimeline extends Model
{
    protected $fillable = [
        'incident_id',
        'event_key',
        'event_label',
        'event_data',
        'created_by_user_id',
    ];

    protected $casts = [
        'event_data' => 'array',
    ];

    public function incident()
    {
        return $this->belongsTo(IncidentReport::class, 'incident_id');
    }
}

