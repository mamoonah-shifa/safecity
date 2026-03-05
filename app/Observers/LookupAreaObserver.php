<?php

namespace App\Observers;

use App\Models\LookupArea;
use App\Models\LookupCity;
use App\Models\LookupDistrict;
use Illuminate\Support\Facades\Log;
use Throwable;

class LookupAreaObserver
{
    public function saving(LookupArea $model)
    {
        try {
            if (!empty($model->city_id)) {
                $city = LookupCity::find($model->city_id);
                $model->city_id_name = $city?->name;

                if ($city && !empty($city->district_id)) {
                    $model->district_id = $city->district_id;

                    $district = LookupDistrict::find($city->district_id);
                    $model->district_id_name = $district?->name;
                }

                if (empty($model->latitude)) {
                    $model->latitude = $city?->latitude;
                }
                if (empty($model->longitude)) {
                    $model->longitude = $city?->longitude;
                }
            }

            if (!empty($model->district_id) && empty($model->district_id_name)) {
                $district = LookupDistrict::find($model->district_id);
                $model->district_id_name = $district?->name;
            }
        } catch (Throwable $e) {
            Log::error('Error in LookupAreaObserver: ' . $e->getMessage());
        }
    }
}
