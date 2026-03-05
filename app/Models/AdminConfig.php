<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdminConfig extends Model
{
    protected $table = 'admin_config';
    public $timestamps = true;
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'key',
        'value',
        'is_active',
        'section_id',
        'section_id_name'
    ];
    protected $casts = [
        'key' => 'string',
        'value' => 'string',
        'is_active' => 'boolean',
        'section_id' => 'integer',
        'section_id_name' => 'string',
        'created_at' => 'date',
        'updated_at' => 'date'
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
    public function section()
    {
        return $this->belongsTo(AdminConfigSection::class, 'section_id');
    }
}
