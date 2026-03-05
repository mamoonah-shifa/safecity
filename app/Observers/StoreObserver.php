<?php

namespace App\Observers;

use App\Models\LookupBusinessType;
use App\Models\LookupCity;
use App\Models\LookupCountry;
use App\Models\LookupState;
use App\Models\LookupStoreTimezone;
use App\Models\Store;
use Illuminate\Support\Facades\Log;
use Throwable;

class StoreObserver
{
    /**
     * Handle the "saving" event.
     *
     * @param  \App\Models\StoreObserver  $model
     * @return void
    */
    public function saving(Store $model)
    {
        try {
            if (!empty($model->business_type_id)) {
                $model->business_type_id_name = LookupBusinessType::find($model->business_type_id)->name;
            }

            if (!empty($model->business_country_id)) {
                $model->business_country_id_name = LookupCountry::find($model->business_country_id)->name;
            }

            if (!empty($model->business_state_id)) {
                $model->business_state_id_name = LookupState::find($model->business_state_id)->name;
            }

            if (!empty($model->business_city_id)) {
                $model->business_city_id_name = LookupCity::find($model->business_city_id)->name;
            }

            if (!empty($model->timezone_id)) {
                $timezone = LookupStoreTimezone::find($model->timezone_id);
                $model->timezone_id_utc = $timezone->utc;
                $model->timezone_id_name = $timezone->name;
            }

        } catch (Throwable $e) {
            Log::error($e);
        }
    }
}
