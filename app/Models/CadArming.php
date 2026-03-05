<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CadArming extends Model
{
    /** 
     * The database table used by the model.
     *
     * @var string
     */
    protected $table = 'cad_arming';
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
        'violation_category_id',
        'violation_category_id_name',
        'violation_subcategory_id',
        'violation_subcategory_id_name',
        'num_plate',
        'vehicle_manufacture_id',
        'vehicle_manufacture_id_name',
        'reason',
        'priority',
        'status',
        'model',
        'created_by_user_id',
        'created_by_user_id_name',
        'vehicle_color_id',
        'vehicle_color_id_name',
        'updated_by_user_id',
        'updated_by_user_id_name',
        'armed_by_user_id',
        'armed_by_user_id_name',
        'created_at',
        'updated_at',
        'deleted_at',
    ];
    /**
     * The attributes excluded from the model's JSON form.
     *
     * @var array
     */
    protected $hidden = [];
    /**
     * The attributes that should be casted to native types.
     *
     * @var array
     */
    protected $casts = [
        'violation_category_id' => 'integer',
        'violation_subcategory_id' => 'integer',
        'num_plate' => 'string',
        'violation_id' => 'integer',
        'description' => 'string',
        'priority' => 'string',
        'status' => 'string',
        'created_by' => 'integer',
        'updated_by' => 'integer',
        'armed_by' => 'integer',
        'disarmed_by' => 'integer',
        'deleted_at' => 'date',
        'created_at' => 'date',
        'updated_at' => 'date',
    ];
    /**
     * The attributes that should be mutated to dates.
     *
     * @var array
     */
    protected $dates = [
        'deleted_at',
        'created_at',
        'updated_at'
    ];
    /**
     * Indicates if the model should be timestamped.
     *
     * @var boolean
     */
    public $timestamps = true;
}
