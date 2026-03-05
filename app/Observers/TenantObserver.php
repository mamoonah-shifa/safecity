<?php

namespace App\Observers;

use App\Models\Tenant;

use Illuminate\Support\Str;

class TenantObserver
{
    /**
     * Handle the "saving" event.
     *
     * @param  \App\Models\TenantObserver  $tenant
     * @return void
    */
    public function creating(Tenant $model)
    {
        $model->id = Str::lower($model->id);
        $model->email = Str::lower($model->email);
    }
}
