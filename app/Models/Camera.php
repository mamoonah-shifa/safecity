<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Prettus\Repository\Contracts\Transformable;
use Prettus\Repository\Traits\TransformableTrait;

/**
 * Class Camera.
 *
 * @package namespace App\Models;
 * @property string     $name
 * @property string     $reference_camera_id
 * @property int        $state_id
 * @property string     $state_id_name
 * @property int        $district_id
 * @property string     $district_id_name
 * @property int        $city_id
 * @property string     $city_id_name
 * @property int        $area_id
 * @property string     $area_id_name 
 * @property int        $location_id
 * @property string     $location_id_name
 * @property string     $status
 * @property int        $created_at
 * @property int        $updated_at
 */
class Camera extends Model
{
    /**
     * The database table used by the model.
     *
     * @var string
     */
    protected $table = 'cameras';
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
        'name',
        'reference_camera_id',
        'state_id',
        'state_id_name',
        'district_id',
        'district_id_name',
        'city_id',
        'city_id_name',
        'area_id',
        'area_id_name',
        'location_id',
        'location_id_name',
        'status',
        'created_at',
        'updated_at',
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
        'reference_camera_id' => 'string',
        'name' => 'string',
        'state_id' => 'integer',
        'state_id_name' => 'string',
        'district_id' => 'integer',
        'district_id_name' => 'string',
        'city_id' => 'integer',
        'city_id_name' => 'string',
        'area_id' => 'integer',
        'area_id_name' => 'string',
        'location_id' => 'int',
        'location_id_name' => 'string',
        'status' => 'string',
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
    /**
     * Indicates if the model should be timestamped.
     *
     * @var boolean
     */
    public $timestamps = true;
    /**
     * The accessors to append to the model's array form.
     *
     * @var array
     */
    protected $appends = ['video_stream_url'];
    /**
     * Get the video stream URL.
     *
     * @return string
     */
    public function getVideoStreamUrlAttribute(): string
    {
        return 'https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/BigBuckBunny.mp4';
    }
    // Scopes...
    // Functions ...
    // Relations ...
    public function locations()
    {
        return $this->hasOne(
            Location::class,
            'location_id',
            'id'
        );
    }
}
