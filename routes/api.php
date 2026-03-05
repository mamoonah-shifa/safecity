<?php

use App\Http\Controllers\Api\Citizen\AuthController as CitizenAuthController;
use App\Http\Controllers\Api\Common\AuthController;
use App\Http\Controllers\Api\Web\IncidentReportController;
use App\Http\Controllers\Api\Web\UserController;
use Illuminate\Support\Facades\Route;


Route::get('test', function () {
    return response()->json(['message' => 'It works']);
});

Route::any('event-feed', 'App\Http\Controllers\Api\Web\HikVisionFeedController@anprAlert');
Route::get('get/excise/vehicle-info', 'App\Http\Controllers\Api\Web\HikVisionFeedController@getExciseVehicleInfo');
// Route::get('get/avlc/vehicle-info', 'App\Http\Controllers\Api\Web\HikVisionFeedController@getAvlcVehicleInfo');
Route::get('get/vehicle-info/excise/within/url', 'App\Http\Controllers\Api\Web\HikVisionFeedController@getExciseVehicleData');
Route::get('get/vehicle-info', 'App\Http\Controllers\Api\Web\HikVisionFeedController@getVehicleVerificationData');
// Route::get('get/vehicle-info', 'App\Http\Controllers\Api\Web\HikVisionFeedController@getDummyVehicleExciseAndAvlcData');
Route::post('camera/live-stream', [\App\Http\Controllers\Api\Web\CameraStreamController::class, 'getLiveStream']);
Route::post('vehicle/location', 'App\Http\Controllers\Api\Web\HikVisionFeedController@getLocationLatLong');
Route::post('hikvision/save-remote-image',  'App\Http\Controllers\Api\Admin\EventFeedController@saveRemoteImage');


Route::prefix('user')->controller(AuthController::class)->group(function () {
    Route::post('signin', 'signin');
    Route::get('sendemailotp/{id}', 'sendEmailOtp');
    Route::post('verifyemailotp', 'verifyEmailOtp');
    Route::get('sendmobileotp/{id}', 'sendMobileOtp');
    Route::post('check-app-version', 'checkAppVersion');
});
Route::prefix('citizen')->controller(CitizenAuthController::class)->group(function () {
    Route::post('signin', 'signin');
    Route::get('sendemailotp/{id}', 'sendEmailOtp');
    Route::post('verifyemailotp', 'verifyEmailOtp');
    Route::get('sendmobileotp/{id}', 'sendMobileOtp');
});

Route::controller(UserController::class)->group(function () {
    // Route::post('signup', 'signup');
    Route::post('signin', 'signin');
    Route::post('start-signup', 'startSignup');
    Route::post('verify-signup-otp', 'verifySignupOtp');
    Route::post('save-vehicle-info', 'saveVehicleInfo');
    Route::post('complete-signup', 'completeSignup');
    Route::post('forget-password', 'forgetPassword');
    Route::post('verify-forget-password-otp', 'verifyForgetPasswordOtp');
    Route::post('reset-password', 'resetPassword');
    // Route::post('signup-otp-generation', 'forgetPassword');
    // Route::post('verify-signup-otp', 'verifyForgetPasswordOtp');
    // Route::post('sendemailotp', 'sendEmailOtp');
    // Route::post('verify-otp', 'verifyEmailOtp');
    // Route::post('reset-password', 'resetPassword');
});

Route::controller(IncidentReportController::class)->group(function () {
    Route::post('incident-report', 'create');
    Route::put('incident-report/{id}', 'update');
    // Route::get('incident-report', 'list');
    Route::get('incident-report/myreport', 'myReport');
});


Route::group(['middleware' => 'auth:sanctum'], function () {
    Route::prefix('user')->controller(AuthController::class)->group(function () {
        Route::post('update-location', 'updateLocation');
        Route::get('signout', 'signout');
    });

    Route::get('signout', 'App\Http\Controllers\Api\Web\UserController@signout');

    Route::post('user/update', 'App\Http\Controllers\Api\Admin\UserController@update');
    Route::post('user/resetpasswordusingcurrent', 'App\Http\Controllers\Api\Admin\UserController@resetPasswordUsingCurrentPassword');
    Route::post('user/change/password', 'App\Http\Controllers\Api\Common\AuthController@signInUserUpdatePassword');
    Route::get('avaya/makecall', 'AvayaController@makeCall');
    Route::post('forgotpassword/updatepassword', 'UserController@forgotPasswordUpdatePassword');
    Route::post('user/location', 'UserController@updateLocation');
    Route::get('vehicles/acknowledgement/{id}', 'App\Http\Controllers\Api\Admin\ViolationActionController@addAcknowledgement');
    Route::post('vehicles/updateaction/{id}', 'App\Http\Controllers\Api\Admin\ViolationActionController@updateAction');
    Route::post('user/ping/acknowledge', 'UserController@acknowledgePing');
});
