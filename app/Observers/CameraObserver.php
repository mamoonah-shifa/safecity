<?php

namespace App\Observers;

use App\Models\Camera;
use App\Models\LookupCity;
use App\Models\LookupArea;
use App\Models\Location;
use Illuminate\Support\Facades\Log;
use Throwable;

class CameraObserver
{
    public function saving(Camera $model)
    {
        try {
            if (!empty($model->city_id)) {
                $model->city_id_name = LookupCity::find($model->city_id)?->name;
            }
        } catch (Throwable $e) {
            Log::error('CameraObserver:: ' . $e->getMessage());
        }

        try {
            if (!empty($model->area_id)) {
                $model->area_id_name = LookupArea::find($model->area_id)?->name;
            }
        } catch (Throwable $e) {
            Log::error('CameraObserver:: area_id_name: ' . $e->getMessage());
        }

        // Location name
        try {
            if (!empty($model->location_id)) {
                $model->location_id_name = Location::find($model->location_id)?->name;
            }
        } catch (Throwable $e) {
            Log::error('CameraObserver:: location_id_name: ' . $e->getMessage());
        }
    }
}
