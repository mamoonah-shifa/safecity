<?php

use Illuminate\Support\Facades\Route;


// Authenticated Route
Route::group(['middleware' => 'auth:sanctum'], function () {

});