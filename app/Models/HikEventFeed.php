<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HikEventFeed extends Model
{
    protected $table = 'hik_event_feed';
    public $timestamps = true;
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'hik_feed',
        'cad_request_body',
        'cad_response_body',
        'cad_response_code'
    ];
}
