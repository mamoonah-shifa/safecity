<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;



/**
 * Class LookupViolationType.
 *
 * @package namespace App\Models;
 */
class LookupViolationType extends Model
{

    protected $table = 'lookup_violation_types';
    public $timestamps = false;
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name',
        'code',
        'fines_amount',
        'fines_act',
        'violation_category_id',
        'violation_category_id_name',
        'color_code',
        'is_dashboard_preview'
    ];
    protected $casts = [
        'fines_amount' => 'decimal:2',
        'fines_act' => 'string',
        'code' => 'string',
        'violation_category_id' => 'integer',
        'violation_category_id_name' => 'string',
        'color_code' => 'string',
        'is_dashboard_preview' => 'boolean',
    ];
    /**
     * Relationship: Each violation type belongs to a violation category.
     */
    public function category()
    {
        return $this->belongsTo(LookupViolationCategory::class, 'violation_category_id');
    }

    /**
     * Accessor: Automatically return violation category name.
     */
    public function getViolationCategoryIdNameAttribute()
    {
        return $this->category ? $this->category->name : null;
    }

    public function violations()
    {
        return $this->belongsToMany(
            Vehicle::class,
            'vehicle_violation',
            'violation_type_id',
            'violation_id'
        );
    }
}
