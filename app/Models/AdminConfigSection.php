<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdminConfigSection extends Model
{
    protected $table = 'admin_config_section';
    public $timestamps = true;
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name',
        'label',
        'is_active',
    ];
    protected $casts = [
        'name' => 'string',
        'label' => 'string',
        'is_active' => 'boolean',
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
    public function configs()
    {
        return $this->hasMany(AdminConfig::class, 'section_id');
    }
}
