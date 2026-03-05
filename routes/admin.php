<?php

use App\Http\Controllers\Api\Admin\AdminConfigController;
use App\Http\Controllers\Api\Admin\CadArmingController;
use App\Http\Controllers\Api\Admin\CameraController;
use App\Http\Controllers\Api\Admin\LocationController;
use App\Http\Controllers\Api\Admin\LookupAreaController;
use App\Http\Controllers\Api\Admin\LookupCityController;
use App\Http\Controllers\Api\Admin\LookupDistrictController;
use App\Http\Controllers\Api\Admin\LookupFeaturesController;
use App\Http\Controllers\Api\Admin\LookupPostingController;
use App\Http\Controllers\Api\Admin\LookupShiftController;
use App\Http\Controllers\Api\Admin\LookupUnitController;
use App\Http\Controllers\Api\Admin\LookupUserIconController;
use App\Http\Controllers\Api\Admin\RoleController;
use App\Http\Controllers\Api\Admin\RptAllLocationSummeryDailyController;
use App\Http\Controllers\Api\Admin\RptAllLocationSummeryHourlyController;
use App\Http\Controllers\Api\Admin\RptAllLocationSummeryMonthlyController;
use App\Http\Controllers\Api\Admin\RptAllLocationSummeryYearlyController;
use App\Http\Controllers\Api\Admin\VehicleController;
use App\Http\Controllers\Api\Admin\UserController;
use App\Http\Controllers\Api\Admin\RptLocationSummeryDailyController;
use App\Http\Controllers\Api\Admin\RptLocationSummeryHourlyController;
use App\Http\Controllers\Api\Admin\RptLocationSummeryMonthlyController;
use App\Http\Controllers\Api\Admin\RptLocationSummeryYearlyController;
use App\Http\Controllers\Api\Admin\LookupViolationActionController;
use App\Http\Controllers\Api\Admin\LookupViolationCategoryController;
use App\Http\Controllers\Api\Admin\LookupViolationTypeController;
use App\Http\Controllers\Api\Admin\RptAllUserSummaryDailyController;
use App\Http\Controllers\Api\Admin\RptAllUserSummaryHourlyController;
use App\Http\Controllers\Api\Admin\RptAllUserSummaryMonthlyController;
use App\Http\Controllers\Api\Admin\RptAllUserSummaryYearlyController;
use App\Http\Controllers\Api\Admin\RptUserSummaryDailyController;
use App\Http\Controllers\Api\Admin\RptUserSummaryHourlyController;
use App\Http\Controllers\Api\Admin\RptUserSummaryMonthlyController;
use App\Http\Controllers\Api\Admin\RptUserSummaryYearlyController;
use App\Http\Controllers\Api\Admin\UserLoginController;
use App\Http\Controllers\Api\Admin\UserReportDashboardController;
use App\Http\Controllers\Api\Admin\UserViolationNotificationController;
use App\Http\Controllers\Api\Admin\ViolationChallanController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;


Route::get('vehicles/count', 'App\Http\Controllers\Api\Admin\ViolationActionController@count');
// Route::post('vehicles/camera/feed', 'App\Http\Controllers\Api\Admin\VehicleController@cameraFeed');
Route::post('violations/create', 'App\Http\Controllers\Api\Admin\EventFeedController@cameraFeed');
// Route::get('lookupfeatures', 'App\Http\Controllers\Api\Admin\LookupFeaturesController@cameraFeed');

Route::controller(LookupFeaturesController::class)->group(function () {
    Route::post('lookupfeatures', 'create');
    Route::put('lookupfeatures/{id}', 'update');
    Route::get('lookupfeatures', 'list');
    Route::get('lookupfeatures/{id}', 'find');
});

Route::controller(LookupUserIconController::class)->group(function () {
    Route::get('lookup-user-icon', 'list');
});

Route::controller(UserController::class)->group(function () {
    Route::post('signin', 'signin');
    Route::post('signout', 'signout');
});

Route::group(['middleware' => 'auth:sanctum'], function () {
    Route::prefix('citizen')->controller(\App\Http\Controllers\Api\Citizen\UserController::class)->group(function () {
        Route::post('users', 'create');
        Route::put('users/{user_id}', 'update');
        Route::get('users', 'list');
        Route::get('users/{user_id}', 'find');
        Route::post('user/ping/create', 'createPing');
        Route::post('users/assign-permissions/{user_id}', 'assignPermission');
        Route::delete('users/{user_id}', 'delete');
    });
    Route::controller(UserController::class)->group(function () {
        Route::post('users', 'create');
        Route::put('users/{user_id}', 'update');
        Route::get('users', 'list');
        Route::get('users/{user_id}', 'find');
        Route::post('user/ping/create', 'createPing');
        Route::post('users/assign-permissions/{user_id}', 'assignPermission');
        Route::delete('users/{user_id}', 'delete');
    });

    Route::controller(CadArmingController::class)->group(function () {
        Route::post('cad-arming', 'create');
        Route::put('cad-arming/{arm_vehicle_id}', 'update');
        Route::get('cad-arming', 'list');
        Route::get('cad-arming/{arm_vehicle_id}', 'find');
    });

    Route::controller(LocationController::class)->group(function () {
        Route::post('locations', 'create');
        Route::put('locations/{id}', 'update');
        Route::get('locations', 'list');
        Route::get('locations/{location_id}', 'find');
    });
    Route::controller(AdminConfigController::class)->group(function () {
        Route::post('app/config', 'create');
        Route::put('app/config/{id}', 'update');
        Route::put('app/settings', 'App\Http\Controllers\Api\Admin\AdminConfigController@updateSetting');
        Route::get('app/config', 'list');
        Route::get('app/config/{app_config_id}', 'find');
    });

    Route::controller(LookupCityController::class)->group(function () {
        Route::post('lookupcities', 'create');
        Route::put('lookupcities/{id}', 'update');
        Route::get('lookupcities', 'list');
        Route::get('lookupcities/{location_id}', 'find');
    });

    Route::controller(LookupDistrictController::class)->group(function () {
        Route::post('lookupdistricts', 'create');
        Route::put('lookupdistricts/{id}', 'update');
        Route::get('lookupdistricts', 'list');
        Route::get('lookupdistricts/{location_id}', 'find');
    });

    //lookuparea
    Route::controller(LookupAreaController::class)->group(function () {
        Route::post('lookupareas', 'create');
        Route::put('lookupareas/{id}', 'update');
        Route::get('lookupareas', 'list');
        Route::get('lookupareas/{location_id}', 'find');
    });

    //camera
    Route::controller(CameraController::class)->group(function () {
        Route::post('cameras', 'create');
        Route::put('cameras/{id}', 'update');
        Route::get('cameras', 'list');
        Route::get('cameras/{location_id}', 'find');
    });

    //role
    Route::controller(RoleController::class)->group(function () {
        Route::get('roles', 'list');
        Route::post('roles', 'create');
        Route::put('roles/{id}', 'update');
        Route::get('roles/{role_id}', 'find');
    });

    Route::controller(VehicleController::class)->group(function () {
        Route::get('vehicles', 'list');
        Route::get('vehicles/{violations_id}', 'find');
        Route::post('check-for-update', 'checkForUpdate');
        Route::get('vehicles/report/download', 'reportDownload');
        // Route::get('vehicles/count', 'App\Http\Controllers\Api\Admin\VehicleController@count');
        Route::post('vehicles/reviewed/add', 'App\Http\Controllers\Api\Admin\ViolationActionController@vehicleMarkReview');
        Route::get('vehicle-manufacturers', 'App\Http\Controllers\Api\Admin\VehicleController@getUniqueManufacturers');
        Route::get('vehicle-colors', 'App\Http\Controllers\Api\Admin\VehicleController@getUniqueVehicleColor');
        Route::get('vehicles/user-report/download', 'userReportDownload');
        Route::get('vehicle-types', 'App\Http\Controllers\Api\Admin\VehicleController@getUniqueVehicleType');
        Route::get('vehicle-models', 'App\Http\Controllers\Api\Admin\VehicleController@getUniqueVehicleModel');
        Route::get('vehicle-owner-types', 'App\Http\Controllers\Api\Admin\VehicleController@getUniqueVehicleOwnerType');
        Route::get('vehicle-cplc-status', 'App\Http\Controllers\Api\Admin\VehicleController@getUniqueVehicleCplcStatus');
    });

    Route::controller(RptLocationSummeryDailyController::class)->group(function () {
        Route::get('report/locations/daily', 'index');
        Route::get('report/locationwise/daily', 'allLocationReportData');
        Route::get('report/locationssummary/daily', 'byLocationDayWiseSummery');
    });

    Route::controller(RptLocationSummeryHourlyController::class)->group(function () {
        Route::get('report/locations/hourly', 'index');
        Route::get('report/locationssummary/hourly', 'byLocationHourWiseSummery');
    });

    Route::controller(RptLocationSummeryMonthlyController::class)->group(function () {
        Route::get('report/locations/monthly', 'index');
        Route::get('report/locationwise/monthly', 'allLocationReportData');
        Route::get('report/locationssummary/monthly', 'byLocationMonthWiseSummery');
    });

    Route::controller(RptLocationSummeryYearlyController::class)->group(function () {
        Route::get('report/locations/yearly', 'index');
        Route::get('report/locationwise/yearly', 'allLocationReportData');
    });

    Route::controller(RptAllLocationSummeryDailyController::class)->group(function () {
        Route::get('report/alllocations/daily', 'index');
        Route::get('report/alllocations/daily', 'indexUserLocationWise');
        Route::get('report/alllocationssummary/daily', 'allLocationDayWiseSummery');
    });

    Route::controller(RptAllLocationSummeryHourlyController::class)->group(function () {
        Route::get('report/alllocations/hourly', 'index');
        Route::get('report/alllocationssummary/hourly', 'allLocationHourWiseSummery');
    });

    Route::controller(RptAllLocationSummeryMonthlyController::class)->group(function () {
        Route::get('report/alllocations/monthly', 'index');
        Route::get('report/alllocationssummary/monthly', 'allLocationMonthWiseSummery');
    });

    Route::controller(RptAllLocationSummeryYearlyController::class)->group(function () {
        Route::get('report/alllocations/yearly', 'index');
    });

    Route::controller(RptUserSummaryDailyController::class)->group(function () {
        Route::get('report/users/daily', 'index');
        Route::get('report/userwise/daily', 'allUserReportData');
        Route::get('report/userssummary/daily', 'byUserDayWiseSummery');
    });

    Route::controller(RptUserSummaryHourlyController::class)->group(function () {
        Route::get('report/users/hourly', 'index');
        Route::get('report/userssummary/hourly', 'byUserHourWiseSummery');
    });

    Route::controller(RptUserSummaryMonthlyController::class)->group(function () {
        Route::get('report/users/monthly', 'index');
        Route::get('report/userwise/monthly', 'allUserReportData');
        Route::get('report/userssummary/monthly', 'byUserMonthWiseSummery');
    });

    Route::controller(RptUserSummaryYearlyController::class)->group(function () {
        Route::get('report/users/yearly', 'index');
        Route::get('report/userwise/yearly', 'allUserReportData');
    });


    Route::controller(RptAllUserSummaryDailyController::class)->group(function () {
        Route::get('report/allusers/daily', 'index');
        Route::get('report/alluserssummary/daily', 'allUserDayWiseSummery');
    });

    Route::controller(RptAllUserSummaryHourlyController::class)->group(function () {
        Route::get('report/allusers/hourly', 'index');
        Route::get('report/alluserssummary/hourly', 'allUserHourWiseSummery');
    });

    Route::controller(RptAllUserSummaryMonthlyController::class)->group(function () {
        Route::get('report/allusers/monthly', 'index');
        Route::get('report/alluserssummary/monthly', 'allUserMonthWiseSummery');
    });

    Route::controller(RptAllUserSummaryYearlyController::class)->group(function () {
        Route::get('report/allusers/yearly', 'index');
    });



    Route::controller(LookupViolationActionController::class)->group(function () {
        Route::get('lookupviolationactions', 'index');
        Route::post('lookupviolationactions', 'create');
        Route::put('lookupviolationactions/{id}', 'update');
        Route::get('lookupviolationactions/{id}', 'find');
    });

    Route::controller(ViolationChallanController::class)->group(function () {
        Route::get('violationchallans', 'list');
        Route::get('violationchallans/{id}', 'find');
        Route::post('violationchallans', 'create');
    });

    Route::controller(LookupViolationTypeController::class)->group(function () {
        Route::post('lookupviolationtypes', 'create');
        Route::put('lookupviolationtypes/{id}', 'update');
        Route::get('lookupviolationtypes', 'list');
        Route::get('lookupviolationtypes/{id}', 'find');
        Route::get('violation-assignment', 'getViolationAssignment');
    });
    Route::controller(LookupViolationCategoryController::class)->group(function () {
        Route::post('lookupviolationcategories', 'create');
        Route::put('lookupviolationcategories/{id}', 'update');
        Route::get('lookupviolationcategories', 'list');
        Route::get('lookupviolationcategories/{id}', 'find');
    });
    Route::controller(UserViolationNotificationController::class)->group(function () {
        Route::post('userviolationnotifications', 'create');
        Route::put('userviolationnotifications/{id}', 'update');
        Route::get('userviolationnotifications', 'list');
        Route::get('userviolationnotifications/{id}', 'find');
    });
    Route::controller(UserLoginController::class)->group(function () {
        Route::post('user-login-history', 'create');
        Route::put('user-login-history/{id}', 'update');
        Route::get('user-login-history', 'list');
        Route::get('user-login-history/{id}', 'find');
    });

    Route::controller(LookupPostingController::class)->group(function () {
        Route::post('lookuppostings', 'create');
        Route::put('lookuppostings/{id}', 'update');
        Route::get('lookuppostings', 'list');
        Route::get('lookuppostings/{id}', 'find');
    });

    Route::controller(LookupUnitController::class)->group(function () {
        Route::post('lookupunits', 'create');
        Route::put('lookupunits/{id}', 'update');
        Route::get('lookupunits', 'list');
        Route::get('lookupunits/{id}', 'find');
    });

    Route::controller(UserReportDashboardController::class)->group(function () {
        Route::get('user-report', 'list');
        Route::post('user-wise-alert-handling-report', 'userWiseAlertHandlingReport');
        Route::post('download-user-wise-alert-handling-report', 'downloadUserWiseAlertHandlingReport');
    });

    Route::controller(LookupShiftController::class)->group(function () {
        Route::post('lookupshifts', 'create');
        Route::put('lookupshifts/{id}', 'update');
        Route::get('lookupshifts', 'list');
        Route::get('lookupshifts/{id}', 'find');
    });
});
