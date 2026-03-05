<?php

namespace App\Observers;

use App\Models\Camera;
use App\Models\Location;
use App\Models\RptLocationSummeryDaily;
use App\Models\User;
use App\Models\Vehicle;
use App\Enums\ViolationType;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Throwable;

class VehicleObserver
{
    public function creating(Vehicle $model)
    {
        try {
            $location = Location::where('reference_location_id', $model->anpr_reference_location_id)->first();
            if ($location) {
                $model->location_id = $location->id;
                $model->location_id_name = $location->name;
            }
        } catch (Throwable $e) {
            Log::error($e->getMessage());
        }

        try {
            $reviewedByUserId = User::where('id', $model->latest_reviewed_by_user_id)->first();
            if ($reviewedByUserId) {
                $model->latest_reviewed_by_user_id = $reviewedByUserId->id;
                $model->latest_reviewed_by_user_id_name = $reviewedByUserId->full_name;
            }
        } catch (Throwable $e) {
            Log::error($e->getMessage());
        }

        try {
            $camera = Camera::where('reference_camera_id', $model->anpr_reference_camera_id)->first();
            if ($camera) {
                $model->camera_id = $camera->id;
                $model->camera_id_name = $camera->name;
            }
        } catch (Throwable $e) {
            Log::error($e->getMessage());
        }

        /* try {
            $model->violation_seat_belt = $model->violation_seat_belt == 1;
            $model->violation_mobile_use = $model->violation_mobile_use == 1;
        } catch (Throwable $e) {
            Log::error($e->getMessage());
        } */

        /* try {
            if (isset($model->camera_feed['excise']['model_year'])) {
                $model->anpr_vehicle_model = $model->camera_feed['excise']['model_year'];
            }
        } catch (Throwable $e) {
            Log::error($e->getMessage());
        } */
    }

    public function updating(Vehicle $model)
    {
        Log::info('updating()');
    }

    public static function updateReporting(Vehicle $model, $violoationTypeIds)
    {
        try {
        } catch (Throwable $e) {
            Log::error($e->getMessage());
        }

        $date = Carbon::parse($model->anpr_snapped_dt);
        $today = $date->format('Y-m-d');
        $yesterday = Carbon::yesterday()->format('Y-m-d');
        $yesterdayData = RptLocationSummeryDaily::where('location_id', $model->location_id)->where('date', $yesterday)->first();
        $todayData = RptLocationSummeryDaily::where('location_id', $model->location_id)->where('date', $today)->first();
        $startTime = $date->format("Y-m-d 00:00:00");
        $endTime = $date->format('Y-m-d 23:59:59');
        $year = $date->format('Y');
        $month = $date->format('m');
        $day = $date->format('d');
        $hour = $date->format('H');
        $startMonth = $date->format("Y-m-1 00:00:00");
        $endMonth = $date->format('Y-m-t 23:59:59');


        if (empty($model->location_id))
            $model->location_id = 0;

        $violationCriminal = in_array(ViolationType::CRO_ARMING, $violoationTypeIds) ? 1 : 0;
        $violationExcise = in_array(ViolationType::EXCISE, $violoationTypeIds) ? 1 : 0;
        $violationNumPlateMismatched = in_array(ViolationType::NUM_PLATE_MISMATCHED, $violoationTypeIds) ? 1 : 0;
        $violationStolen = in_array(ViolationType::STOLEN, $violoationTypeIds) ? 1 : 0;
        $violationMadeMismatched = in_array(ViolationType::VEHICLE_MANUFACTURE_MISMATCHED, $violoationTypeIds) ? 1 : 0;
        $violationColorMismatched = in_array(ViolationType::COLOR_MISMATCHED, $violoationTypeIds) ? 1 : 0;
        $violationGovernmentArming = in_array(ViolationType::GOVERNMENT_ARMING, $violoationTypeIds) ? 1 : 0;
        $violationVehicleTypeMismatched = in_array(ViolationType::ANPR_VEHICLE_TYPE_MISMATCHED, $violoationTypeIds) ? 1 : 0;
        $violationSnatched = in_array(ViolationType::VEHICLE_SNATCHED, $violoationTypeIds) ? 1 : 0;
        $violationBurned = in_array(ViolationType::VEHICLE_BURNED, $violoationTypeIds) ? 1 : 0;
        $violationWanted = in_array(ViolationType::VEHICLE_WANTED, $violoationTypeIds) ? 1 : 0;
        $violationFrArming = in_array(ViolationType::VEHICLE_CTD_WANTED, $violoationTypeIds) ? 1 : 0;
        $violationVehicleCtdRedbook = in_array(ViolationType::VEHICLE_CTD_REDBOOK, $violoationTypeIds) ? 1 : 0;
        $violationVehicleCtdBlackbook = in_array(ViolationType::VEHICLE_CTD_BLACKBOOK, $violoationTypeIds) ? 1 : 0;
        $violationWantedCtdGraybook = in_array(ViolationType::VEHICLE_CTD_GRAYBOOK, $violoationTypeIds) ? 1 : 0;
        $violationSeatBelt = in_array(ViolationType::SEAT_BELT, $violoationTypeIds) ? 1 : 0;
        $violationMobileUse = in_array(ViolationType::MOBILE_USE, $violoationTypeIds) ? 1 : 0;
        $violationNotRegisteredAFR = in_array(ViolationType::VIOLATION_NOT_REGISTERED_AFR, $violoationTypeIds) ? 1 : 0;
        $violationNotRegisteredAPL = in_array(ViolationType::VIOLATION_NOT_REGISTERED_APL, $violoationTypeIds) ? 1 : 0;
        $violationUnknown = in_array(ViolationType::VIOLATION_UNKNOWN, $violoationTypeIds) ? 1 : 0;
        $violationCadArming = in_array(ViolationType::CAD_ARMING, $violoationTypeIds) ? 1 : 0;
        $violationAnprMadeMismatched = in_array(ViolationType::ANPR_VEHICLE_MODEL_MISMATCHED, $violoationTypeIds) ? 1 : 0;
        $violationOverSpeeding = in_array(ViolationType::OVER_SPEEDING, $violoationTypeIds) ? 1 : 0;
        $violationJumpingRedLight = in_array(ViolationType::JUMPING_RED_LIGHT, $violoationTypeIds) ? 1 : 0;
        $violationWithoutHelmet = in_array(ViolationType::WITHOUT_HELMET, $violoationTypeIds) ? 1 : 0;
        $violationWrongDirection = in_array(ViolationType::WRONG_DIRECTION, $violoationTypeIds) ? 1 : 0;
        $violationModelMismatch = in_array(ViolationType::ANPR_VEHICLE_MODEL_MISMATCHED, $violoationTypeIds) ? 1 : 0;
        $violationTotalAnpr = $violationModelMismatch + $violationWrongDirection + $violationWithoutHelmet + $violationJumpingRedLight + $violationOverSpeeding + $violationExcise + $violationNumPlateMismatched + $violationColorMismatched + $violationStolen + $violationSnatched + $violationBurned + $violationWanted + $violationMadeMismatched + $violationSeatBelt + $violationMobileUse + $violationGovernmentArming + $violationVehicleTypeMismatched + $violationNotRegisteredAFR + $violationNotRegisteredAPL + $violationUnknown + $violationFrArming + $violationCadArming + $violationAnprMadeMismatched;
        $violationCritical = $violationModelMismatch + $violationWrongDirection + $violationWithoutHelmet + $violationJumpingRedLight + $violationOverSpeeding + $violationCriminal + $violationStolen + $violationSnatched + $violationBurned + $violationWanted + $violationColorMismatched + $violationMadeMismatched + $violationNotRegisteredAFR + $violationNotRegisteredAPL + $violationUnknown + $violationGovernmentArming + $violationFrArming + $violationCadArming + $violationAnprMadeMismatched;
        $violationMinor = $violationExcise + $violationSeatBelt + $violationMobileUse;

        $sql = "INSERT IGNORE INTO rpt_location_hourly_summeries
    (
        date, year, month, day, hour, location_id, location_id_name,
        violation_criminal, violation_excise, violation_num_plate_mismatched,
        violation_color_mismatched, violation_stolen, violation_snatched,
        violation_burned, violation_wanted, violation_made_mismatched,
        violation_seat_belt, violation_mobile_use, violation_vehicle_type_mismatched,
        violation_critical, violation_minor, violation_not_registered_afr,
        violation_not_registered_apl, violation_unknown, violation_fr_arming, violation_government_arming, violation_cad_arming, violation_total_anpr, violation_model_mismatch, violation_ctd_redbook, violation_ctd_blackbook, violation_ctd_graybook
    )
    VALUES (
        '{$today}', {$year}, {$month}, {$day}, {$hour},
        {$model->location_id}, '{$model->location_id_name}',
        {$violationCriminal}, {$violationExcise}, {$violationNumPlateMismatched},
        {$violationColorMismatched}, {$violationStolen}, {$violationSnatched},
        {$violationBurned}, {$violationWanted}, {$violationMadeMismatched},
        {$violationSeatBelt}, {$violationMobileUse}, {$violationVehicleTypeMismatched},
        {$violationCritical}, {$violationMinor}, {$violationNotRegisteredAFR},
        {$violationNotRegisteredAPL}, {$violationUnknown}, {$violationFrArming}, {$violationGovernmentArming}, {$violationCadArming}, {$violationTotalAnpr}, {$violationModelMismatch}, {$violationVehicleCtdRedbook}, {$violationVehicleCtdBlackbook}, {$violationWantedCtdGraybook}
    )
    ON DUPLICATE KEY UPDATE
        violation_criminal = violation_criminal + VALUES(violation_criminal),
        violation_excise = violation_excise + VALUES(violation_excise),
        violation_num_plate_mismatched = violation_num_plate_mismatched + VALUES(violation_num_plate_mismatched),
        violation_color_mismatched = violation_color_mismatched + VALUES(violation_color_mismatched),
        violation_stolen = violation_stolen + VALUES(violation_stolen),
        violation_snatched = violation_snatched + VALUES(violation_snatched),
        violation_burned = violation_burned + VALUES(violation_burned),
        violation_wanted = violation_wanted + VALUES(violation_wanted),
        violation_made_mismatched = violation_made_mismatched + VALUES(violation_made_mismatched),
        violation_seat_belt = violation_seat_belt + VALUES(violation_seat_belt),
        violation_mobile_use = violation_mobile_use + VALUES(violation_mobile_use),
        violation_government_arming = violation_government_arming + VALUES(violation_government_arming),
        violation_not_registered_afr = violation_not_registered_afr + VALUES(violation_not_registered_afr),
        violation_not_registered_apl = violation_not_registered_apl + VALUES(violation_not_registered_apl),
        violation_unknown = violation_unknown + VALUES(violation_unknown),
        violation_vehicle_type_mismatched = violation_vehicle_type_mismatched + VALUES(violation_vehicle_type_mismatched),
        violation_fr_arming = violation_fr_arming + VALUES(violation_fr_arming),
        violation_cad_arming = violation_cad_arming + VALUES(violation_cad_arming),
        violation_total_anpr = violation_total_anpr + VALUES(violation_total_anpr),
        violation_model_mismatch = violation_model_mismatch + VALUES(violation_model_mismatch),
        violation_ctd_redbook = violation_ctd_redbook + VALUES(violation_ctd_redbook),
        violation_ctd_blackbook = violation_ctd_blackbook + VALUES(violation_ctd_blackbook),
        violation_ctd_graybook = violation_ctd_graybook + VALUES(violation_ctd_graybook),
        violation_critical = violation_critical 
            + VALUES(violation_criminal) + VALUES(violation_stolen) + VALUES(violation_snatched)
            + VALUES(violation_burned) + VALUES(violation_wanted) + VALUES(violation_color_mismatched)
            + VALUES(violation_made_mismatched) + VALUES(violation_vehicle_type_mismatched)
            + VALUES(violation_not_registered_afr) + VALUES(violation_not_registered_apl) 
            + VALUES(violation_unknown) + VALUES(violation_government_arming) + VALUES(violation_fr_arming) + VALUES(violation_cad_arming),
        violation_minor = violation_minor 
            + VALUES(violation_excise) + VALUES(violation_num_plate_mismatched)
            + VALUES(violation_seat_belt) + VALUES(violation_mobile_use)";
        DB::insert($sql);

        DB::table('rpt_location_hourly_summeries')
            ->where('date', $today)
            ->where('hour', $hour)
            ->where('location_id', $model->location_id)
            ->increment('vehicle_count');


        // Step 1: Insert/Update Daily Summaries
        $sql = "INSERT IGNORE INTO rpt_location_daily_summeries 
        (date, year, month,
        day,
        location_id,
        location_id_name,
        vehicle_count,
        violation_criminal,
        violation_excise,
        violation_num_plate_mismatched,
        violation_color_mismatched,
        violation_stolen,
        violation_snatched,
        violation_burned,
        violation_wanted,
        violation_made_mismatched,
        violation_seat_belt,
        violation_mobile_use,
        violation_vehicle_type_mismatched,
        violation_critical,
        violation_minor,
        violation_not_registered_afr,
        violation_not_registered_apl,
        violation_unknown, 
        violation_fr_arming,
        violation_government_arming,
        violation_cad_arming,
        violation_total_anpr,
        violation_model_mismatch,
        violation_ctd_redbook, 
        violation_ctd_blackbook, 
        violation_ctd_graybook
    )
    SELECT
        '{$today}',
        {$year},
        {$month},
        {$day},
        {$model->location_id},
        '{$model->location_id_name}',
        SUM(vehicle_count),
        SUM(violation_criminal),
        SUM(violation_excise),
        SUM(violation_num_plate_mismatched),
        SUM(violation_color_mismatched),
        SUM(violation_stolen),
        SUM(violation_snatched),
        SUM(violation_burned),
        SUM(violation_wanted),
        SUM(violation_made_mismatched),
        SUM(violation_seat_belt),
        SUM(violation_mobile_use),
        SUM(violation_vehicle_type_mismatched),
        SUM(violation_critical),
        SUM(violation_minor),
        SUM(violation_not_registered_afr),
        SUM(violation_not_registered_apl),
        SUM(violation_unknown),
        SUM(violation_fr_arming),
        SUM(violation_government_arming),
        SUM(violation_cad_arming),
        SUM(violation_total_anpr),
        SUM(violation_model_mismatch),
        SUM(violation_ctd_redbook),
        SUM(violation_ctd_blackbook),
        SUM(violation_ctd_graybook)

    FROM rpt_location_hourly_summeries
    WHERE location_id = {$model->location_id}
      AND date BETWEEN '{$startTime}' AND '{$endTime}'
    ON DUPLICATE KEY UPDATE
        vehicle_count = VALUES(vehicle_count),
        violation_criminal = VALUES(violation_criminal),
        violation_excise = VALUES(violation_excise),
        violation_num_plate_mismatched = VALUES(violation_num_plate_mismatched),
        violation_color_mismatched = VALUES(violation_color_mismatched),
        violation_stolen = VALUES(violation_stolen),
        violation_snatched = VALUES(violation_snatched),
        violation_burned = VALUES(violation_burned),
        violation_wanted = VALUES(violation_wanted),
        violation_made_mismatched = VALUES(violation_made_mismatched),
        violation_seat_belt = VALUES(violation_seat_belt),
        violation_mobile_use = VALUES(violation_mobile_use),
        violation_vehicle_type_mismatched = VALUES(violation_vehicle_type_mismatched),
        violation_critical = VALUES(violation_critical),
        violation_minor = VALUES(violation_minor),
        violation_not_registered_afr = VALUES(violation_not_registered_afr),
        violation_not_registered_apl = VALUES(violation_not_registered_apl),
        violation_unknown = VALUES(violation_unknown),
        violation_government_arming = VALUES(violation_government_arming),
        violation_fr_arming = VALUES(violation_fr_arming),
        violation_cad_arming = VALUES(violation_cad_arming),
        violation_total_anpr = VALUES(violation_total_anpr),
        violation_model_mismatch = VALUES(violation_model_mismatch),
        violation_ctd_redbook = VALUES(violation_ctd_redbook),
        violation_ctd_blackbook = VALUES(violation_ctd_blackbook),
        violation_ctd_graybook = VALUES(violation_ctd_graybook)";
        DB::insert($sql);


        $sql = "INSERT IGNORE INTO rpt_location_monthly_summeries
        (
            year,
            month,
            location_id,
            location_id_name,
            vehicle_count,
            violation_criminal,
            violation_excise,
            violation_num_plate_mismatched,
            violation_color_mismatched,
            violation_stolen,
            violation_snatched,
            violation_burned,
            violation_wanted,
            violation_made_mismatched,
            violation_seat_belt,
            violation_mobile_use,
            violation_vehicle_type_mismatched,
            violation_critical,
            violation_minor,
            violation_not_registered_afr,
            violation_not_registered_apl,
            violation_unknown,
            violation_fr_arming,
            violation_government_arming,
            violation_cad_arming,
            violation_total_anpr,
            violation_model_mismatch,
            violation_ctd_redbook,
            violation_ctd_blackbook,
            violation_ctd_graybook
        )
        SELECT
            {$year},
            {$month},
            {$model->location_id},
            '{$model->location_id_name}',
            SUM(vehicle_count) as vehicle_count,
            SUM(violation_criminal) as violation_criminal,
            SUM(violation_excise) as violation_excise,
            SUM(violation_num_plate_mismatched) as violation_num_plate_mismatched,
            SUM(violation_color_mismatched) as violation_color_mismatched,
            SUM(violation_stolen) as violation_stolen,
            SUM(violation_snatched) as violation_snatched,
            SUM(violation_burned) as violation_burned,
            SUM(violation_wanted) as violation_wanted,
            SUM(violation_made_mismatched) as violation_made_mismatched,
            SUM(violation_seat_belt) as violation_seat_belt,
            SUM(violation_mobile_use) as violation_mobile_use,
            SUM(violation_vehicle_type_mismatched) as violation_vehicle_type_mismatched,
            SUM(violation_critical) as violation_critical,
            SUM(violation_minor) as violation_minor,
            SUM(violation_not_registered_afr) as violation_not_registered_afr,
            SUM(violation_not_registered_apl) as violation_not_registered_apl,
            SUM(violation_unknown) as violation_unknown,
            SUM(violation_fr_arming),
            SUM(violation_government_arming),
            SUM(violation_cad_arming),
            SUM(violation_total_anpr),
            SUM(violation_model_mismatch),
            SUM(violation_ctd_redbook),
            SUM(violation_ctd_blackbook),
            SUM(violation_ctd_graybook)
        FROM rpt_location_daily_summeries
        WHERE location_id = {$model->location_id}
        AND (year='{$year}' AND month='{$month}')
        ON DUPLICATE KEY UPDATE
            vehicle_count = VALUES(vehicle_count),
            violation_criminal = VALUES(violation_criminal),
            violation_excise = VALUES(violation_excise),
            violation_num_plate_mismatched = VALUES(violation_num_plate_mismatched),
            violation_color_mismatched = VALUES(violation_color_mismatched),
            violation_stolen = VALUES(violation_stolen),
            violation_snatched = VALUES(violation_snatched),
            violation_burned = VALUES(violation_burned),
            violation_wanted = VALUES(violation_wanted),
            violation_made_mismatched = VALUES(violation_made_mismatched),
            violation_seat_belt = VALUES(violation_seat_belt),
            violation_mobile_use = VALUES(violation_mobile_use),
            violation_vehicle_type_mismatched = VALUES(violation_vehicle_type_mismatched),
            violation_critical = VALUES(violation_critical),
            violation_minor = VALUES(violation_minor),
            violation_not_registered_afr = VALUES(violation_not_registered_afr),
            violation_not_registered_apl = VALUES(violation_not_registered_apl),
            violation_unknown = VALUES(violation_unknown),
            violation_government_arming = VALUES(violation_government_arming),
            violation_fr_arming = VALUES(violation_fr_arming),
            violation_cad_arming = VALUES(violation_cad_arming),
            violation_total_anpr = VALUES(violation_total_anpr),
            violation_model_mismatch = VALUES(violation_model_mismatch),
            violation_ctd_redbook = VALUES(violation_ctd_redbook),
            violation_ctd_blackbook = VALUES(violation_ctd_blackbook),
            violation_ctd_graybook = VALUES(violation_ctd_graybook)
            ";

        DB::insert($sql);


        $sql = "INSERT IGNORE INTO rpt_location_yearly_summeries
    (
        year,
        location_id,
        location_id_name,
        vehicle_count,
        violation_criminal,
        violation_excise,
        violation_num_plate_mismatched,
        violation_color_mismatched,
        violation_stolen,
        violation_snatched,
        violation_burned,
        violation_wanted,
        violation_made_mismatched,
        violation_seat_belt,
        violation_mobile_use,
        violation_vehicle_type_mismatched,
        violation_critical,
        violation_minor,
        violation_not_registered_afr,
        violation_not_registered_apl,
        violation_unknown,
        violation_fr_arming,
        violation_government_arming,
        violation_cad_arming,
        violation_total_anpr,
        violation_model_mismatch,
        violation_ctd_redbook,
        violation_ctd_blackbook,
        violation_ctd_graybook
    )
    SELECT
        {$year},
        {$model->location_id},
        '{$model->location_id_name}',
        SUM(vehicle_count) as vehicle_count,
        SUM(violation_criminal) as violation_criminal,
        SUM(violation_excise) as violation_excise,
        SUM(violation_num_plate_mismatched) as violation_num_plate_mismatched,
        SUM(violation_color_mismatched) as violation_color_mismatched,
        SUM(violation_stolen) as violation_stolen,
        SUM(violation_snatched) as violation_snatched,
        SUM(violation_burned) as violation_burned,
        SUM(violation_wanted) as violation_wanted,
        SUM(violation_made_mismatched) as violation_made_mismatched,
        SUM(violation_seat_belt) as violation_seat_belt,
        SUM(violation_mobile_use) as violation_mobile_use,
        SUM(violation_vehicle_type_mismatched) as violation_vehicle_type_mismatched,
        SUM(violation_critical) as violation_critical,
        SUM(violation_minor) as violation_minor,
        SUM(violation_not_registered_afr) as violation_not_registered_afr,
        SUM(violation_not_registered_apl) as violation_not_registered_apl,
        SUM(violation_unknown) as violation_unknown,
        SUM(violation_fr_arming),
        SUM(violation_government_arming),
        SUM(violation_cad_arming),
        SUM(violation_total_anpr),
        SUM(violation_model_mismatch),
        SUM(violation_ctd_redbook),
        SUM(violation_ctd_blackbook),
        SUM(violation_ctd_graybook)

    FROM rpt_location_monthly_summeries
    WHERE location_id = {$model->location_id}
      AND year = '{$year}'
    ON DUPLICATE KEY UPDATE
        vehicle_count = VALUES(vehicle_count),
        violation_criminal = VALUES(violation_criminal),
        violation_excise = VALUES(violation_excise),
        violation_num_plate_mismatched = VALUES(violation_num_plate_mismatched),
        violation_color_mismatched = VALUES(violation_color_mismatched),
        violation_stolen = VALUES(violation_stolen),
        violation_snatched = VALUES(violation_snatched),
        violation_burned = VALUES(violation_burned),
        violation_wanted = VALUES(violation_wanted),
        violation_made_mismatched = VALUES(violation_made_mismatched),
        violation_seat_belt = VALUES(violation_seat_belt),
        violation_mobile_use = VALUES(violation_mobile_use),
        violation_vehicle_type_mismatched = VALUES(violation_vehicle_type_mismatched),
        violation_critical = VALUES(violation_critical),
        violation_minor = VALUES(violation_minor),
        violation_not_registered_afr = VALUES(violation_not_registered_afr),
        violation_not_registered_apl = VALUES(violation_not_registered_apl),
        violation_unknown = VALUES(violation_unknown),
        violation_government_arming = VALUES(violation_government_arming),
        violation_fr_arming = VALUES(violation_fr_arming),
        violation_cad_arming = VALUES(violation_cad_arming),
        violation_total_anpr = VALUES(violation_total_anpr),
        violation_model_mismatch = VALUES(violation_model_mismatch),
        violation_ctd_redbook = VALUES(violation_ctd_redbook),
        violation_ctd_blackbook = VALUES(violation_ctd_blackbook),
        violation_ctd_graybook = VALUES(violation_ctd_graybook)
        ";

        DB::insert($sql);


        $sql = "INSERT IGNORE INTO rpt_all_location_hourly_summeries
        (
            date,
            year,
            month,
            day,
            hour,
            vehicle_count,
            violation_criminal,
            violation_excise,
            violation_num_plate_mismatched,
            violation_color_mismatched,
            violation_stolen,
            violation_snatched,
            violation_burned,
            violation_wanted,
            violation_made_mismatched,
            violation_seat_belt,
            violation_mobile_use,
            violation_vehicle_type_mismatched,
            violation_critical,
            violation_minor,
            violation_not_registered_afr,
            violation_not_registered_apl,
            violation_unknown,
            violation_fr_arming,
            violation_government_arming,
            violation_cad_arming,
            violation_total_anpr,
            violation_model_mismatch,
            violation_ctd_redbook,
            violation_ctd_blackbook,
            violation_ctd_graybook
        )
        SELECT
            '{$today}',
            {$year},
            {$month},
            {$day},
            {$hour},
            SUM(vehicle_count) as vehicle_count,
            SUM(violation_criminal) as violation_criminal,
            SUM(violation_excise) as violation_excise,
            SUM(violation_num_plate_mismatched) as violation_num_plate_mismatched,
            SUM(violation_color_mismatched) as violation_color_mismatched,
            SUM(violation_stolen) as violation_stolen,
            SUM(violation_snatched) as violation_snatched,
            SUM(violation_burned) as violation_burned,
            SUM(violation_wanted) as violation_wanted,
            SUM(violation_made_mismatched) as violation_made_mismatched,
            SUM(violation_seat_belt) as violation_seat_belt,
            SUM(violation_mobile_use) as violation_mobile_use,
            SUM(violation_vehicle_type_mismatched) as violation_vehicle_type_mismatched,
            SUM(violation_critical) as violation_critical,
            SUM(violation_minor) as violation_minor,
            SUM(violation_not_registered_afr) as violation_not_registered_afr,
            SUM(violation_not_registered_apl) as violation_not_registered_apl,
            SUM(violation_unknown) as violation_unknown,
            SUM(violation_fr_arming),
            SUM(violation_government_arming),
            SUM(violation_cad_arming),
            SUM(violation_total_anpr),
            SUM(violation_model_mismatch),
            SUM(violation_ctd_redbook),
            SUM(violation_ctd_blackbook),
            SUM(violation_ctd_graybook)
        FROM rpt_location_hourly_summeries
        WHERE date BETWEEN '{$startTime}' AND '{$endTime}'
        ON DUPLICATE KEY UPDATE
            vehicle_count = VALUES(vehicle_count),
            violation_criminal = VALUES(violation_criminal),
            violation_excise = VALUES(violation_excise),
            violation_num_plate_mismatched = VALUES(violation_num_plate_mismatched),
            violation_color_mismatched = VALUES(violation_color_mismatched),
            violation_stolen = VALUES(violation_stolen),
            violation_snatched = VALUES(violation_snatched),
            violation_burned = VALUES(violation_burned),
            violation_wanted = VALUES(violation_wanted),
            violation_made_mismatched = VALUES(violation_made_mismatched),
            violation_seat_belt = VALUES(violation_seat_belt),
            violation_mobile_use = VALUES(violation_mobile_use),
            violation_vehicle_type_mismatched = VALUES(violation_vehicle_type_mismatched),
            violation_critical = VALUES(violation_critical),
            violation_minor = VALUES(violation_minor),
            violation_not_registered_afr = VALUES(violation_not_registered_afr),
            violation_not_registered_apl = VALUES(violation_not_registered_apl),
            violation_unknown = VALUES(violation_unknown),
            violation_government_arming = VALUES(violation_government_arming),
            violation_fr_arming = VALUES(violation_fr_arming),
            violation_cad_arming = VALUES(violation_cad_arming),
            violation_total_anpr = VALUES(violation_total_anpr),
            violation_model_mismatch = VALUES(violation_model_mismatch),
            violation_ctd_redbook = VALUES(violation_ctd_redbook),
            violation_ctd_blackbook = VALUES(violation_ctd_blackbook),
            violation_ctd_graybook = VALUES(violation_ctd_graybook)
            ";

        DB::insert($sql);

        // Insert / Update Daily Aggregated Data
        $sql = "INSERT IGNORE INTO rpt_all_location_daily_summeries
        (
            date,
            year,
            month,
            day,
            vehicle_count,
            violation_criminal,
            violation_excise,
            violation_num_plate_mismatched,
            violation_color_mismatched,
            violation_stolen,
            violation_snatched,
            violation_burned,
            violation_wanted,
            violation_made_mismatched,
            violation_seat_belt,
            violation_mobile_use,
            violation_vehicle_type_mismatched,
            violation_critical,
            violation_minor,
            violation_not_registered_afr,
            violation_not_registered_apl,
            violation_unknown,
            violation_fr_arming,
            violation_government_arming,
            violation_cad_arming,
            violation_total_anpr,
            violation_model_mismatch,
            violation_ctd_redbook,
            violation_ctd_blackbook,
            violation_ctd_graybook
        )
        SELECT
            '{$today}',
            {$year},
            {$month},
            {$day},
            SUM(vehicle_count) as vehicle_count,
            SUM(violation_criminal) as violation_criminal,
            SUM(violation_excise) as violation_excise,
            SUM(violation_num_plate_mismatched) as violation_num_plate_mismatched,
            SUM(violation_color_mismatched) as violation_color_mismatched,
            SUM(violation_stolen) as violation_stolen,
            SUM(violation_snatched) as violation_snatched,
            SUM(violation_burned) as violation_burned,
            SUM(violation_wanted) as violation_wanted,
            SUM(violation_made_mismatched) as violation_made_mismatched,
            SUM(violation_seat_belt) as violation_seat_belt,
            SUM(violation_mobile_use) as violation_mobile_use,
            SUM(violation_vehicle_type_mismatched) as violation_vehicle_type_mismatched,
            SUM(violation_critical) as violation_critical,
            SUM(violation_minor) as violation_minor,
            SUM(violation_not_registered_afr) as violation_not_registered_afr,
            SUM(violation_not_registered_apl) as violation_not_registered_apl,
            SUM(violation_unknown) as violation_unknown,
            SUM(violation_fr_arming),
            SUM(violation_government_arming),
            SUM(violation_cad_arming),
            SUM(violation_total_anpr),
            SUM(violation_model_mismatch),
            SUM(violation_ctd_redbook),
            SUM(violation_ctd_blackbook),
            SUM(violation_ctd_graybook)
        FROM rpt_location_daily_summeries
        WHERE date BETWEEN '{$startTime}' AND '{$endTime}'
        ON DUPLICATE KEY UPDATE
            vehicle_count = VALUES(vehicle_count),
            violation_criminal = VALUES(violation_criminal),
            violation_excise = VALUES(violation_excise),
            violation_num_plate_mismatched = VALUES(violation_num_plate_mismatched),
            violation_color_mismatched = VALUES(violation_color_mismatched),
            violation_stolen = VALUES(violation_stolen),
            violation_snatched = VALUES(violation_snatched),
            violation_burned = VALUES(violation_burned),
            violation_wanted = VALUES(violation_wanted),
            violation_made_mismatched = VALUES(violation_made_mismatched),
            violation_seat_belt = VALUES(violation_seat_belt),
            violation_mobile_use = VALUES(violation_mobile_use),
            violation_vehicle_type_mismatched = VALUES(violation_vehicle_type_mismatched),
            violation_critical = VALUES(violation_critical),
            violation_minor = VALUES(violation_minor),
            violation_not_registered_afr = VALUES(violation_not_registered_afr),
            violation_not_registered_apl = VALUES(violation_not_registered_apl),
            violation_unknown = VALUES(violation_unknown),
            violation_government_arming = VALUES(violation_government_arming),
            violation_fr_arming = VALUES(violation_fr_arming),
            violation_cad_arming = VALUES(violation_cad_arming),
            violation_total_anpr = VALUES(violation_total_anpr),
            violation_model_mismatch = VALUES(violation_model_mismatch),
            violation_ctd_redbook = VALUES(violation_ctd_redbook),
            violation_ctd_blackbook = VALUES(violation_ctd_blackbook),
            violation_ctd_graybook = VALUES(violation_ctd_graybook)
            ";

        DB::insert($sql);
        
        $sql = "INSERT IGNORE INTO rpt_all_location_monthly_summeries
        (
            year,
            month,
            vehicle_count,
            violation_criminal,
            violation_excise,
            violation_num_plate_mismatched,
            violation_color_mismatched,
            violation_stolen,
            violation_snatched,
            violation_burned,
            violation_wanted,
            violation_made_mismatched,
            violation_seat_belt,
            violation_mobile_use,
            violation_vehicle_type_mismatched,
            violation_critical,
            violation_minor,
            violation_not_registered_afr,
            violation_not_registered_apl,
            violation_unknown,
            violation_fr_arming,
            violation_government_arming,
            violation_cad_arming,
            violation_total_anpr,
            violation_model_mismatch,
            violation_ctd_redbook,
            violation_ctd_blackbook,
            violation_ctd_graybook
        )
        SELECT
            {$year},
            {$month},
            SUM(vehicle_count),
            SUM(violation_criminal),
            SUM(violation_excise),
            SUM(violation_num_plate_mismatched),
            SUM(violation_color_mismatched),
            SUM(violation_stolen),
            SUM(violation_snatched),
            SUM(violation_burned),
            SUM(violation_wanted),
            SUM(violation_made_mismatched),
            SUM(violation_seat_belt),
            SUM(violation_mobile_use),
            SUM(violation_vehicle_type_mismatched),
            SUM(violation_critical),
            SUM(violation_minor),
            SUM(violation_not_registered_afr),
            SUM(violation_not_registered_apl),
            SUM(violation_unknown),
            SUM(violation_fr_arming),
            SUM(violation_government_arming),
            SUM(violation_cad_arming),
            SUM(violation_total_anpr),
            SUM(violation_model_mismatch),
            SUM(violation_ctd_redbook),
            SUM(violation_ctd_blackbook),
            SUM(violation_ctd_graybook)
        FROM rpt_all_location_daily_summeries
        WHERE year='{$year}' AND month='{$month}'
        ON DUPLICATE KEY UPDATE
            vehicle_count = VALUES(vehicle_count),
            violation_criminal = VALUES(violation_criminal),
            violation_excise = VALUES(violation_excise),
            violation_num_plate_mismatched = VALUES(violation_num_plate_mismatched),
            violation_color_mismatched = VALUES(violation_color_mismatched),
            violation_stolen = VALUES(violation_stolen),
            violation_snatched = VALUES(violation_snatched),
            violation_burned = VALUES(violation_burned),
            violation_wanted = VALUES(violation_wanted),
            violation_made_mismatched = VALUES(violation_made_mismatched),
            violation_seat_belt = VALUES(violation_seat_belt),
            violation_mobile_use = VALUES(violation_mobile_use),
            violation_vehicle_type_mismatched = VALUES(violation_vehicle_type_mismatched),
            violation_critical = VALUES(violation_critical),
            violation_minor = VALUES(violation_minor),
            violation_not_registered_afr = VALUES(violation_not_registered_afr),
            violation_not_registered_apl = VALUES(violation_not_registered_apl),
            violation_unknown = VALUES(violation_unknown),
            violation_government_arming = VALUES(violation_government_arming),
            violation_fr_arming = VALUES(violation_fr_arming),
            violation_cad_arming = VALUES(violation_cad_arming),
            violation_total_anpr = VALUES(violation_total_anpr),
            violation_model_mismatch = VALUES(violation_model_mismatch),
            violation_ctd_redbook = violation_ctd_redbook + VALUES(violation_ctd_redbook),
            violation_ctd_blackbook = violation_ctd_blackbook + VALUES(violation_ctd_blackbook),
            violation_ctd_graybook = violation_ctd_graybook + VALUES(violation_ctd_graybook)
            ";

        DB::insert($sql);

        $sql = "INSERT INTO rpt_all_location_yearly_summeries
                (
                    year,
                    vehicle_count,
                    violation_criminal,
                    violation_excise,
                    violation_num_plate_mismatched,
                    violation_color_mismatched,
                    violation_stolen,
                    violation_snatched,
                    violation_burned,
                    violation_wanted,
                    violation_made_mismatched,
                    violation_seat_belt,
                    violation_mobile_use,
                    violation_vehicle_type_mismatched,
                    violation_critical,
                    violation_minor,
                    violation_not_registered_afr,
                    violation_not_registered_apl,
                    violation_unknown,
                    violation_fr_arming,
                    violation_government_arming,
                    violation_cad_arming,
                    violation_total_anpr,
                    violation_model_mismatch,
                    violation_ctd_redbook,
                    violation_ctd_blackbook,
                    violation_ctd_graybook
                )
                SELECT
                    {$year},
                    SUM(vehicle_count) as vehicle_count,
                    SUM(violation_criminal) as violation_criminal,
                    SUM(violation_excise) as violation_excise,
                    SUM(violation_num_plate_mismatched) as violation_num_plate_mismatched,
                    SUM(violation_color_mismatched) as violation_color_mismatched,
                    SUM(violation_stolen) as violation_stolen,
                    SUM(violation_snatched) as violation_snatched,
                    SUM(violation_burned) as violation_burned,
                    SUM(violation_wanted) as violation_wanted,
                    SUM(violation_made_mismatched) as violation_made_mismatched,
                    SUM(violation_seat_belt) as violation_seat_belt,
                    SUM(violation_mobile_use) as violation_mobile_use,
                    SUM(violation_vehicle_type_mismatched) as violation_vehicle_type_mismatched,
                    SUM(violation_critical) as violation_critical,
                    SUM(violation_minor) as violation_minor,
                    SUM(violation_not_registered_afr) as violation_not_registered_afr,
                    SUM(violation_not_registered_apl) as violation_not_registered_apl,
                    SUM(violation_unknown) as violation_unknown,
                    SUM(violation_fr_arming),
                    SUM(violation_government_arming),
                    SUM(violation_cad_arming),
                    SUM(violation_total_anpr),
                    SUM(violation_model_mismatch),
                    SUM(violation_ctd_redbook),
                    SUM(violation_ctd_blackbook),
                    SUM(violation_ctd_graybook)
                FROM rpt_all_location_monthly_summeries
                WHERE year='{$year}'
                ON DUPLICATE KEY UPDATE
                    vehicle_count = VALUES(vehicle_count),
                    violation_criminal = VALUES(violation_criminal),
                    violation_excise = VALUES(violation_excise),
                    violation_num_plate_mismatched = VALUES(violation_num_plate_mismatched),
                    violation_color_mismatched = VALUES(violation_color_mismatched),
                    violation_stolen = VALUES(violation_stolen),
                    violation_snatched = VALUES(violation_snatched),
                    violation_burned = VALUES(violation_burned),
                    violation_wanted = VALUES(violation_wanted),
                    violation_made_mismatched = VALUES(violation_made_mismatched),
                    violation_seat_belt = VALUES(violation_seat_belt),
                    violation_mobile_use = VALUES(violation_mobile_use),
                    violation_vehicle_type_mismatched = VALUES(violation_vehicle_type_mismatched),
                    violation_critical = VALUES(violation_critical),
                    violation_minor = VALUES(violation_minor),
                    violation_not_registered_afr = VALUES(violation_not_registered_afr),
                    violation_not_registered_apl = VALUES(violation_not_registered_apl),
                    violation_unknown = VALUES(violation_unknown),
                    violation_government_arming = VALUES(violation_government_arming),
                    violation_fr_arming = VALUES(violation_fr_arming),
                    violation_cad_arming = VALUES(violation_cad_arming),
                    violation_total_anpr = VALUES(violation_total_anpr),
                    violation_model_mismatch = VALUES(violation_model_mismatch),
                    violation_ctd_redbook = violation_ctd_redbook + VALUES(violation_ctd_redbook),
                    violation_ctd_blackbook = violation_ctd_blackbook + VALUES(violation_ctd_blackbook),
                    violation_ctd_graybook = violation_ctd_graybook + VALUES(violation_ctd_graybook)
                    ";

        DB::insert($sql);
    }

    static function parseViolationDetails($requestAnpr)
    {
        $violationDetailsRaw = $requestAnpr['anpr_violation_details'] ?? '';
        $violationDetails = Str::lower($violationDetailsRaw);
        // Log::info("Violation Details: " . $violationDetails);

        $violationMobileUse = $requestAnpr['violation_mobile_use'] ?? 0;
        $violationSeatBelt = $requestAnpr['violation_seat_belt'] ?? 0;
        $crimeDetails = Str::lower($requestAnpr['CRIME'] ?? '');

        $violationTypeIds = [];

        // Simple mappings (keyword => ViolationType constant)
        $keywordMappings = [
            'criminal' => ViolationType::CRO_ARMING,
            'excise' => ViolationType::EXCISE,
            'plat mismatched' => ViolationType::NUM_PLATE_MISMATCHED,
            'manufacturer mismatched' => ViolationType::VEHICLE_MANUFACTURE_MISMATCHED,
            'excise record not found' => ViolationType::EXCISE,
            'not registered/afr' => ViolationType::VIOLATION_NOT_REGISTERED_AFR,
            'not registered/apl' => ViolationType::VIOLATION_NOT_REGISTERED_APL,
            'unknown' => ViolationType::VIOLATION_UNKNOWN,
            'not registered' => ViolationType::EXCISE,
            'color mismatched' => ViolationType::COLOR_MISMATCHED,
            'government vehicle' => ViolationType::GOVERNMENT_ARMING,
            'applied for registration' => ViolationType::VIOLATION_NOT_REGISTERED_AFR,
            'FR arming' => ViolationType::VEHICLE_CTD_WANTED,
            'CAD arming' => ViolationType::CAD_ARMING,
            'vehicle type mismatched' => ViolationType::ANPR_VEHICLE_TYPE_MISMATCHED,
            'made mismatched' => ViolationType::ANPR_VEHICLE_MODEL_MISMATCHED,
            'over speeding' => ViolationType::OVER_SPEEDING,
            'without helmet' => ViolationType::WITHOUT_HELMET,
            'ctd redbook' => ViolationType::VEHICLE_CTD_REDBOOK,
            'ctd blackbook' => ViolationType::VEHICLE_CTD_BLACKBOOK,
            'ctd graybook' => ViolationType::VEHICLE_CTD_GRAYBOOK,

        ];

        foreach ($keywordMappings as $keyword => $type) {
            if (Str::contains($violationDetails, $keyword)) {
                $violationTypeIds[] = $type;
            }
        }

        // Crime related checks (priority on CRIME field, fallback to violationDetails)
        $crimeKeywords = [
            'stolen' => ViolationType::STOLEN,
            'snatched' => ViolationType::VEHICLE_SNATCHED,
            'burnt' => ViolationType::VEHICLE_BURNED,
            'wanted' => ViolationType::VEHICLE_WANTED,
        ];

        $crimeSource = $crimeDetails ?: $violationDetails;
        foreach ($crimeKeywords as $keyword => $type) {
            if (Str::contains($crimeSource, $keyword)) {
                $violationTypeIds[] = $type;
            }
        }

        // Seat belt violation
        if (Str::contains($violationDetails, 'seatbelt unfastened') || $violationSeatBelt == 1) {
            $violationTypeIds[] = ViolationType::SEAT_BELT;
        }

        // Mobile use violation
        if ($violationMobileUse == 1) {
            $violationTypeIds[] = ViolationType::MOBILE_USE;
        }

        // Remove duplicates (if any keyword matches multiple times)
        $violationTypeIds = array_unique($violationTypeIds);

        // Log::info("Parsed Violation Types: ", $violationTypeIds);

        return $violationTypeIds;
    }


    public static function parseHighAlert(array $violationTypeIds): bool
    {
        try {
            /* Log::info("parseHighAlert method triggered", [
                'input_violation_type_ids' => $violationTypeIds
            ]); */

            // List of violation types considered as high alert
            $highAlertViolations = [
                ViolationType::CRO_ARMING,
                ViolationType::STOLEN,
                ViolationType::VEHICLE_SNATCHED,
                ViolationType::VEHICLE_BURNED,
                ViolationType::VEHICLE_WANTED,
                ViolationType::COLOR_MISMATCHED,
                ViolationType::ANPR_VEHICLE_TYPE_MISMATCHED,
                ViolationType::VEHICLE_MANUFACTURE_MISMATCHED,
                ViolationType::VIOLATION_NOT_REGISTERED_AFR,
                ViolationType::VIOLATION_NOT_REGISTERED_APL,
                ViolationType::VIOLATION_UNKNOWN,
                ViolationType::VEHICLE_CTD_WANTED,
                ViolationType::GOVERNMENT_ARMING,
                ViolationType::CAD_ARMING,
                ViolationType::OVER_SPEEDING,
                ViolationType::ANPR_VEHICLE_MODEL_MISMATCHED,
                ViolationType::WITHOUT_HELMET,
                ViolationType::VEHICLE_CTD_REDBOOK,
                ViolationType::VEHICLE_CTD_BLACKBOOK,
                ViolationType::VEHICLE_CTD_GRAYBOOK
            ];

            // Check if any high alert violation exists
            $intersect = array_intersect($highAlertViolations, $violationTypeIds);

            if (!empty($intersect)) {
                Log::warning("High alert violation detected", [
                    'matched_violations' => $intersect,
                    'all_input_ids' => $violationTypeIds
                ]);
                return true;
            }

            /* Log::info("No high alert violation found", [
                'all_input_ids' => $violationTypeIds
            ]); */
            return false;
        } catch (Throwable $e) {
            Log::error("Exception in parseHighAlert method", [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'input_violation_type_ids' => $violationTypeIds
            ]);
            return false;
        }
    }


    public static function updateActionCount(Vehicle $model): void
    {
        $dateTime = Carbon::parse($model->anpr_snapped_dt);

        $today = $dateTime->toDateString();
        $hour = $dateTime->hour;
        $year = $dateTime->year;
        $month = $dateTime->month;
        $locationId = $model->location_id;

        $startTime = $dateTime->copy()->startOfHour()->toDateTimeString();
        $endTime = $dateTime->copy()->endOfHour()->toDateTimeString();

        try {
            $runUpdateQuery = function (string $table, string $subQuery, string $where, array $context = []) {
                $sql = "UPDATE {$table} rpt, ({$subQuery}) ac
                    SET rpt.vehicle_action_count = ac.vehicle_action_count
                    WHERE {$where}";

                /* Log::info("Updating summary table in updateActionCount()", [
                    'table' => $table,
                    'where' => $where,
                    'context' => $context,
                    'query' => $sql
                ]); */

                DB::statement($sql);
            };

            $summaries = [
                [
                    'table' => 'rpt_location_hourly_summeries',
                    'sub' => "SELECT COUNT(1) AS vehicle_action_count
                              FROM violations
                              WHERE anpr_snapped_dt BETWEEN '{$startTime}' AND '{$endTime}'
                              AND latest_action_id IS NOT NULL
                              AND location_id = {$locationId}",
                    'where' => "date='{$today}' AND hour={$hour} AND location_id={$locationId}",
                    'context' => ['scope' => 'Hourly', 'location' => $locationId, 'hour' => $hour]
                ],
                [
                    'table' => 'rpt_location_daily_summeries',
                    'sub' => "SELECT SUM(vehicle_action_count) AS vehicle_action_count
                              FROM rpt_location_hourly_summeries
                              WHERE date='{$today}' AND location_id={$locationId}",
                    'where' => "date='{$today}' AND location_id={$locationId}",
                    'context' => ['scope' => 'Daily', 'location' => $locationId, 'date' => $today]
                ],
                [
                    'table' => 'rpt_location_monthly_summeries',
                    'sub' => "SELECT SUM(vehicle_action_count) AS vehicle_action_count
                              FROM rpt_location_daily_summeries
                              WHERE year={$year} AND month={$month} AND location_id={$locationId}",
                    'where' => "year={$year} AND month={$month} AND location_id={$locationId}",
                    'context' => ['scope' => 'Monthly', 'location' => $locationId, 'month' => $month, 'year' => $year]
                ],
                [
                    'table' => 'rpt_location_yearly_summeries',
                    'sub' => "SELECT SUM(vehicle_action_count) AS vehicle_action_count
                              FROM rpt_location_monthly_summeries
                              WHERE year={$year} AND location_id={$locationId}",
                    'where' => "year={$year} AND location_id={$locationId}",
                    'context' => ['scope' => 'Yearly', 'location' => $locationId, 'year' => $year]
                ],
                [
                    'table' => 'rpt_all_location_hourly_summeries',
                    'sub' => "SELECT SUM(vehicle_action_count) AS vehicle_action_count
                              FROM rpt_location_hourly_summeries
                              WHERE date='{$today}' AND hour={$hour}",
                    'where' => "date='{$today}' AND hour={$hour}",
                    'context' => ['scope' => 'All-Location Hourly', 'hour' => $hour, 'date' => $today]
                ],
                [
                    'table' => 'rpt_all_location_daily_summeries',
                    'sub' => "SELECT SUM(vehicle_action_count) AS vehicle_action_count
                              FROM rpt_location_daily_summeries
                              WHERE date='{$today}'",
                    'where' => "date='{$today}'",
                    'context' => ['scope' => 'All-Location Daily', 'date' => $today]
                ],
                [
                    'table' => 'rpt_all_location_monthly_summeries',
                    'sub' => "SELECT SUM(vehicle_action_count) AS vehicle_action_count
                              FROM rpt_location_daily_summeries
                              WHERE year={$year} AND month={$month}",
                    'where' => "year={$year} AND month={$month}",
                    'context' => ['scope' => 'All-Location Monthly', 'month' => $month, 'year' => $year]
                ],
                [
                    'table' => 'rpt_all_location_yearly_summeries',
                    'sub' => "SELECT SUM(vehicle_action_count) AS vehicle_action_count
                              FROM rpt_location_monthly_summeries
                              WHERE year={$year}",
                    'where' => "year={$year}",
                    'context' => ['scope' => 'All-Location Yearly', 'year' => $year]
                ],
            ];

            foreach ($summaries as $summary) {
                $runUpdateQuery(
                    $summary['table'],
                    $summary['sub'],
                    $summary['where'],
                    $summary['context']
                );
            }

            /* Log::info("Action count update completed successfully in updateActionCount()", [
                'vehicle_id' => $model->id,
                'location_id' => $locationId,
                'datetime' => $dateTime->toDateTimeString()
            ]); */
        } catch (Throwable $e) {
            /* Log::error("Error updating action count in updateActionCount()", [
                'vehicle_id' => $model->id ?? null,
                'location_id' => $locationId ?? null,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]); */
        }
    }


    public static function updateAcknowledgmentCount(Vehicle $model)
    {
        $date = Carbon::parse($model->anpr_snapped_dt);

        $today = $date->format('Y-m-d');
        $hour = $date->format('H');
        $year = $date->format('Y');
        $month = $date->format('m');
        $locationId = $model->location_id;

        $startTime = $date->copy()->startOfHour()->toDateTimeString();
        $endTime = $date->copy()->endOfHour()->toDateTimeString();

        try {
            $runUpdate = function (string $table, string $subQuery, string $where, array $context = []) {
                $sql = "UPDATE {$table} rpt, ({$subQuery}) ac
                    SET rpt.vehicle_ack_count = ac.vehicle_ack_count
                    WHERE {$where}";

                Log::info("Acknowledgment summary update in updateAcknowledgmentCount()", [
                    'table' => $table,
                    'where' => $where,
                    'context' => $context,
                ]);

                DB::statement($sql);
            };

            $updates = [
                [
                    'table' => 'rpt_location_hourly_summeries',
                    'sub' => "SELECT COUNT(1) AS vehicle_ack_count
                              FROM violations
                              WHERE anpr_snapped_dt BETWEEN '{$startTime}' AND '{$endTime}'
                                AND latest_ack_user_id IS NOT NULL
                                AND location_id = {$locationId}",
                    'where' => "date='{$today}' AND hour={$hour} AND location_id={$locationId}",
                    'context' => ['scope' => 'Location Hourly', 'hour' => $hour, 'date' => $today, 'location' => $locationId],
                ],
                [
                    'table' => 'rpt_location_daily_summeries',
                    'sub' => "SELECT SUM(vehicle_ack_count) AS vehicle_ack_count
                              FROM rpt_location_hourly_summeries
                              WHERE date='{$today}' AND location_id={$locationId}",
                    'where' => "date='{$today}' AND location_id={$locationId}",
                    'context' => ['scope' => 'Location Daily', 'date' => $today, 'location' => $locationId],
                ],
                [
                    'table' => 'rpt_location_monthly_summeries',
                    'sub' => "SELECT SUM(vehicle_ack_count) AS vehicle_ack_count
                              FROM rpt_location_daily_summeries
                              WHERE year={$year} AND month={$month} AND location_id={$locationId}",
                    'where' => "year={$year} AND month={$month} AND location_id={$locationId}",
                    'context' => ['scope' => 'Location Monthly', 'year' => $year, 'month' => $month, 'location' => $locationId],
                ],
                [
                    'table' => 'rpt_location_yearly_summeries',
                    'sub' => "SELECT SUM(vehicle_ack_count) AS vehicle_ack_count
                              FROM rpt_location_monthly_summeries
                              WHERE year={$year} AND location_id={$locationId}",
                    'where' => "year={$year} AND location_id={$locationId}",
                    'context' => ['scope' => 'Location Yearly', 'year' => $year, 'location' => $locationId],
                ],
                [
                    'table' => 'rpt_all_location_hourly_summeries',
                    'sub' => "SELECT SUM(vehicle_ack_count) AS vehicle_ack_count
                              FROM rpt_location_hourly_summeries
                              WHERE date='{$today}' AND hour={$hour}",
                    'where' => "date='{$today}' AND hour={$hour}",
                    'context' => ['scope' => 'All Location Hourly', 'hour' => $hour, 'date' => $today],
                ],
                [
                    'table' => 'rpt_all_location_daily_summeries',
                    'sub' => "SELECT SUM(vehicle_ack_count) AS vehicle_ack_count
                              FROM rpt_location_daily_summeries
                              WHERE date='{$today}'",
                    'where' => "date='{$today}'",
                    'context' => ['scope' => 'All Location Daily', 'date' => $today],
                ],
                [
                    'table' => 'rpt_all_location_monthly_summeries',
                    'sub' => "SELECT SUM(vehicle_ack_count) AS vehicle_ack_count
                              FROM rpt_all_location_daily_summeries
                              WHERE year={$year} AND month={$month}",
                    'where' => "year={$year} AND month={$month}",
                    'context' => ['scope' => 'All Location Monthly', 'year' => $year, 'month' => $month],
                ],
                [
                    'table' => 'rpt_all_location_yearly_summeries',
                    'sub' => "SELECT SUM(vehicle_ack_count) AS vehicle_ack_count
                              FROM rpt_all_location_monthly_summeries
                              WHERE year={$year}",
                    'where' => "year={$year}",
                    'context' => ['scope' => 'All Location Yearly', 'year' => $year],
                ],
            ];

            foreach ($updates as $update) {
                $runUpdate($update['table'], $update['sub'], $update['where'], $update['context']);
            }

            Log::info("Acknowledgment count updated successfully...updateAcknowledgmentCount()", [
                'vehicle_id' => $model->id,
                'location_id' => $locationId,
                'timestamp' => $date->toDateTimeString(),
            ]);
        } catch (Throwable $e) {
            Log::error("Failed to update acknowledgment count in updateAcknowledgmentCount()", [
                'vehicle_id' => $model->id ?? null,
                'location_id' => $model->location_id ?? null,
                'error' => $e->getMessage(),
            ]);
        }
    }


    public static function updateMissedCount(Vehicle $model): void
    {
        $date = Carbon::parse($model->anpr_snapped_dt);

        $today = $date->format('Y-m-d');
        $hour = (int) $date->format('H');
        $year = (int) $date->format('Y');
        $month = (int) $date->format('m');
        $locationId = (int) $model->location_id;

        $startTime = $date->clone()->startOfHour()->toDateTimeString();
        $endTime = $date->clone()->endOfHour()->toDateTimeString();

        try {
            DB::transaction(function () use ($today, $hour, $year, $month, $locationId, $startTime, $endTime, $model, $date) {

                // 🔹 Common SQL runner with binding + logging
                $runUpdate = function (string $table, string $subQuery, string $where, array $context = []) {
                    $sql = "UPDATE {$table} rpt, ({$subQuery}) ac
                        SET rpt.vehicle_missed_count = ac.vehicle_missed_count
                        WHERE {$where}";

                    Log::info("Updating missed count", [
                        'table' => $table,
                        'where' => $where,
                        'context' => $context,
                    ]);

                    DB::statement($sql);
                };

                $updates = [
                    [
                        'table' => 'rpt_location_hourly_summeries',
                        'sub' => "SELECT COALESCE(COUNT(1), 0) AS vehicle_missed_count
                              FROM violations
                              WHERE anpr_snapped_dt BETWEEN '{$startTime}' AND '{$endTime}'
                                AND missed_location_ids IS NOT NULL
                                AND location_id = {$locationId}",
                        'where' => "date='{$today}' AND hour={$hour} AND location_id={$locationId}",
                        'context' => ['scope' => 'Location Hourly', 'hour' => $hour, 'date' => $today, 'location' => $locationId],
                    ],
                    [
                        'table' => 'rpt_location_daily_summeries',
                        'sub' => "SELECT COALESCE(SUM(vehicle_missed_count), 0) AS vehicle_missed_count
                              FROM rpt_location_hourly_summeries
                              WHERE date='{$today}' AND location_id={$locationId}",
                        'where' => "date='{$today}' AND location_id={$locationId}",
                        'context' => ['scope' => 'Location Daily', 'date' => $today, 'location' => $locationId],
                    ],
                    [
                        'table' => 'rpt_location_monthly_summeries',
                        'sub' => "SELECT COALESCE(SUM(vehicle_missed_count), 0) AS vehicle_missed_count
                              FROM rpt_location_daily_summeries
                              WHERE year={$year} AND month={$month} AND location_id={$locationId}",
                        'where' => "year={$year} AND month={$month} AND location_id={$locationId}",
                        'context' => ['scope' => 'Location Monthly', 'year' => $year, 'month' => $month, 'location' => $locationId],
                    ],
                    [
                        'table' => 'rpt_location_yearly_summeries',
                        'sub' => "SELECT COALESCE(SUM(vehicle_missed_count), 0) AS vehicle_missed_count
                              FROM rpt_location_monthly_summeries
                              WHERE year={$year} AND location_id={$locationId}",
                        'where' => "year={$year} AND location_id={$locationId}",
                        'context' => ['scope' => 'Location Yearly', 'year' => $year, 'location' => $locationId],
                    ],
                    [
                        'table' => 'rpt_all_location_hourly_summeries',
                        'sub' => "SELECT COALESCE(SUM(vehicle_missed_count), 0) AS vehicle_missed_count
                              FROM rpt_location_hourly_summeries
                              WHERE date='{$today}' AND hour={$hour}",
                        'where' => "date='{$today}' AND hour={$hour}",
                        'context' => ['scope' => 'All Location Hourly', 'hour' => $hour, 'date' => $today],
                    ],
                    [
                        'table' => 'rpt_all_location_daily_summeries',
                        'sub' => "SELECT COALESCE(SUM(vehicle_missed_count), 0) AS vehicle_missed_count
                              FROM rpt_location_daily_summeries
                              WHERE date='{$today}'",
                        'where' => "date='{$today}'",
                        'context' => ['scope' => 'All Location Daily', 'date' => $today],
                    ],
                    [
                        'table' => 'rpt_all_location_monthly_summeries',
                        'sub' => "SELECT COALESCE(SUM(vehicle_missed_count), 0) AS vehicle_missed_count
                              FROM rpt_all_location_daily_summeries
                              WHERE year={$year} AND month={$month}",
                        'where' => "year={$year} AND month={$month}",
                        'context' => ['scope' => 'All Location Monthly', 'year' => $year, 'month' => $month],
                    ],
                    [
                        'table' => 'rpt_all_location_yearly_summeries',
                        'sub' => "SELECT COALESCE(SUM(vehicle_missed_count), 0) AS vehicle_missed_count
                              FROM rpt_all_location_monthly_summeries
                              WHERE year={$year}",
                        'where' => "year={$year}",
                        'context' => ['scope' => 'All Location Yearly', 'year' => $year],
                    ],
                ];

                // 🔹 Execute updates
                foreach ($updates as $update) {
                    $runUpdate($update['table'], $update['sub'], $update['where'], $update['context']);
                }

                Log::info("Missed count updated successfully", [
                    'vehicle_id' => $model->id,
                    'location_id' => $locationId,
                    'timestamp' => $date->toDateTimeString(),
                ]);
            });
        } catch (Throwable $e) {
            Log::error("Failed to update missed count", [
                'vehicle_id' => $model->id ?? null,
                'location_id' => $model->location_id ?? null,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
        }
    }



    private static function calculateChangePercentVehicleCount($current, $previous)
    {
        if ($previous == 0 || is_null($previous)) {
            return null;
        }
        return round((($current - $previous) / $previous) * 100, 2);
    }
    private static function calculatePercentCriticalCount($current, $previous)
    {
        if ($previous == 0 || is_null($previous)) {
            return null;
        }
        return round((($current - $previous) / $previous) * 100, 2);
    }
    private static function calculateViolationMinorCount($current, $previous)
    {
        if ($previous == 0 || is_null($previous)) {
            return null;
        }
        return round((($current - $previous) / $previous) * 100, 2);
    }
    private static function calculatechangePercentVehicleActionCount($current, $previous)
    {
        if ($previous == 0 || is_null($previous)) {
            return null;
        }
        return round((($current - $previous) / $previous) * 100, 2);
    }
}
