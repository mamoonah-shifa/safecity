<?php

namespace App\Models;

use App\Models\Camera;
use App\Models\LookupCity;
use App\Models\LookupDistrict;
use Illuminate\Database\Eloquent\Model;

class Location extends Model
{
    protected $table = 'locations';
    protected $primaryKey = 'id';
    protected $fillable = [
        'name',
        'reference_location_id',
        'latitude',
        'longitude',
        'district_id',
        'district_id_name',
        'city_id',
        'city_id_name',
        'area_id',
        'area_id_name',
        'forward_area_ids',
        'forward_area_ids_name',
        'status',
        'location_order_number',
        'forwarded_location_count',
        'forward_location_ids',
        'forward_location_ids_name',
        'created_at',
        'updated_at'
    ];
    protected $hidden = [];
    protected $casts = [
        'reference_location_id' => 'string',
        'name' => 'string',
        'latitude' => 'double',
        'longitude' => 'double',
        'district_id' => 'integer',
        'district_id_name' => 'string',
        'city_id' => 'integer',
        'city_id_name' => 'string',
        'status' => 'string',
        'location_order_number' => 'integer',
        'forwarded_location_count' => 'integer',
        'forward_location_ids' => 'array',
        'forward_location_ids_name' => 'array',
        'forward_area_ids' => 'array',
        'forward_area_ids_name' => 'array',
        'created_at' => 'date',
        'updated_at' => 'date'
    ];
    protected $dates = ['created_at', 'updated_at'];
    public $timestamps = true;
    /**
     * Accessors to append automatically in JSON response.
     *
     * @var array
     */
    // protected $appends = ['camera_ids', 'camera_ids_name'];
    /**
     * Relation: Location has many Cameras.
     */
    public function cameras()
    {
        return $this->hasMany(Camera::class, 'location_id', 'id');
    }
    /**
     * Get only camera IDs for this location.
     *
     * @return array
     */
    public function getCameraIdsAttribute(): array
    {
        return $this->cameras()->pluck('id')->toArray();
    }
    /**
     * Get camera details: id, name, video_stream_url.
     *
     * @return array
     */
    public function getCameraIdsNameAttribute(): array
    {
        return $this->cameras()
            ->select('id', 'name')
            ->get()
            ->map(function ($camera) {
                return [
                    'id' => $camera->id,
                    'name' => $camera->name,
                    'video_stream_url' => $camera->video_stream_url,
                ];
            })
            ->toArray();
    }
    public function lookupCity()
    {
        return $this->belongsTo(LookupCity::class, 'city_id');
    }
    public function lookupdistrict()
    {
        return $this->belongsTo(LookupDistrict::class, 'district_id');
    }
    public function forwardedLocations()
    {
        return $this->belongsToMany(Location::class, 'location_forwards', 'location_id', 'forwarded_location_id');
    }
}
