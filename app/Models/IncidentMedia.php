<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IncidentMedia extends Model
{
    protected $fillable = [
        'incident_id',
        'media_type',
        'media_path',
        'uploaded_by_user_id',
    ];

    public function incident()
    {
        return $this->belongsTo(IncidentReport::class, 'incident_id');
    }
}

