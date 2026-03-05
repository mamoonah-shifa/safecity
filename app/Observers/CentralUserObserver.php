<?php

namespace App\Observers;

use App\Models\CentralUser;

use Illuminate\Support\Str;

class CentralUserObserver
{
    /**
     * Handle the user "saving" event.
     *
     * @param  \App\Models\User  $model
     * @return void
    */
    public function creating(CentralUser $model)
    {
        if(empty($model->username))
            $model->username = $model->email;
            
        $model->username = Str::lower($model->username);
        $model->password = bcrypt($model->password);
    }
}
