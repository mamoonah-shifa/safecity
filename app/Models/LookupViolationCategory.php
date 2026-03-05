<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LookupViolationCategory extends Model
{
    protected $table = 'lookup_violation_categories';

    protected $fillable = [
        'name',
        'is_active',
        'order_by',
        'is_dashboard_preview',
        'category_type'
    ];
    protected $casts = [
        'is_active' => 'boolean',
        'order_by' => 'integer',
        'is_dashboard_preview' => 'boolean',
        'category_type' => 'string'
    ];
    /**
     * Relationship: A category has many violation types.
     */
    public function violationTypes()
    {
        return $this->hasMany(LookupViolationType::class, 'violation_category_id');
    }
}
