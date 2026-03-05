<?php

namespace App\Observers;

use App\Models\LookupDistrict;
use App\Models\Location;
use App\Models\LookupArea;
use App\Models\LookupCity;
use Illuminate\Support\Facades\Log;
use Throwable;

class LocationObserver
{
    public function saving(Location $model)
    {
        try {
            if (!empty($model->city_id)) {
                $lookupCity = LookupCity::find($model->city_id);
                $model->city_id_name = $lookupCity?->name;

                // Set district_id if city has one
                if ($lookupCity && !empty($lookupCity->district_id)) {
                    $model->district_id = $lookupCity->district_id;

                    // Also set district name
                    $lookupDistrict = LookupDistrict::find($lookupCity->district_id);
                    $model->district_id_name = $lookupDistrict?->name;
                }
            }
        } catch (Throwable $e) {
            Log::error('Error setting city/district name on LocationObserver: ' . $e->getMessage());
        }

        // in case district_id already set but not from city
        try {
            if (!empty($model->district_id) && empty($model->district_id_name)) {
                $lookupDistrict = LookupDistrict::find($model->district_id);
                $model->district_id_name = $lookupDistrict?->name;
            }
        } catch (Throwable $e) {
            Log::error('Error setting district name fallback in LocationObserver: ' . $e->getMessage());
        }

        try {
            if (!empty($model->area_id)) {
                $lookupArea = LookupArea::find($model->area_id);
                $model->area_id_name = $lookupArea?->name;
            }
        } catch (Throwable $e) {
            Log::error('Error setting area_id_name in LocationObserver: ' . $e->getMessage());
        }

        // Forward Areas
        try {
            $areaIds = $model->forward_area_ids;
            if (is_array($areaIds) && !empty($areaIds)) {
                $model->forward_area_ids_name = LookupArea::select(['id', 'name'])
                    ->whereIn('id', $areaIds)
                    ->orderBy('name', 'asc')
                    ->get()
                    ->toArray();
            }
        } catch (Throwable $e) {
            Log::error('Error setting forward_area_ids_name in LocationObserver: ' . $e->getMessage());
        }

        //forwarded locations
        try {
            $forwardIds = $model->forward_location_ids;

            if (is_array($forwardIds) && !empty($forwardIds)) {
                $model->forward_location_ids_name = Location::select(['id', 'name'])->whereIn('id', $forwardIds)->orderBy('name', 'asc')->get()->toArray();
            }
        } catch (Throwable $e) {
            Log::error('Error setting forward_location_ids_name in LocationObserver: ' . $e->getMessage());
        }
    }
}
