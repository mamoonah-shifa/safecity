<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class UserViolationReceive
 * 
 * @property int $id
 *
 * @package App\Models
 */
class UserViolationReceive extends Model
{
    protected $table = 'user_violation_receives';
    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'violation_id',
        'is_dispatched',
    ];


}
