<?php

namespace App\Observers;

use App\Models\User;

use Illuminate\Support\Facades\Hash;

use Illuminate\Support\Str;

class UserObserver
{
    /**
     * Handle the user "saving" event.
     *
     * @param  \App\Models\User  $model
     * @return void
     */
    public function saving(User $model)
    {
        if (empty($model->username))
            $model->username = $model->email;

        $model->username = Str::lower($model->username);
        $model->email = $model->username;

    }

}
