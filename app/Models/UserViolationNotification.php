<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserViolationNotification extends Model
{
    use HasFactory;

    protected $table = 'user_violation_notifications';

    protected $fillable = [
        'violation_id',
        'user_id',
        'user_name',
        'notified_at',
        'acknowledged_at',
        'action_taken_at',
        'action_remarks',
        'action_medias',
    ];

    protected $dates = [
        'notified_at',
        'acknowledged_at',
        'action_taken_at',
        'created_at',
        'updated_at',
    ];

    // Relation to violation
    public function violation()
    {
        return $this->belongsTo(Vehicle::class, 'violation_id', 'id');
    }

    // Relation to user
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
