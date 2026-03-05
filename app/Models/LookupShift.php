<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class LookupShift
 *
 * @package App\Models
 *
 * @property int    $id
 * @property string $shift_start_time   // Format: HH:MM:SS
 * @property string $shift_end_time     // Format: HH:MM:SS
 * @property bool   $is_active
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 */
class LookupShift extends Model
{
    /**
     * The database table used by the model.
     *
     * @var string
     */
    protected $table = 'lookup_shifts';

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
        'shift_start_time',
        'shift_end_time',
        'is_active',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'shift_start_time' => 'datetime:H:i:s',
        'shift_end_time'   => 'datetime:H:i:s',
        'is_active'        => 'boolean',
        'created_at'       => 'datetime',
        'updated_at'       => 'datetime',
    ];

    /**
     * Indicates if the model should be timestamped.
     *
     * @var bool
     */
    public $timestamps = true;

    /**
     * The attributes that should be hidden for arrays/JSON.
     *
     * @var array
     */
    protected $hidden = [];

    // Relations
    // public function users()
    // {
    //     return $this->hasMany(User::class, 'shift_id');
    // }

    // Helper method example
    public function getDurationAttribute()
    {
        if (!$this->shift_start_time || !$this->shift_end_time) {
            return null;
        }

        $start = \Carbon\Carbon::parse($this->shift_start_time);
        $end   = \Carbon\Carbon::parse($this->shift_end_time);

        
        if ($end->lt($start)) {
            $end->addDay();
        }

        return $start->diff($end)->format('%H:%I hours');
    }
}
