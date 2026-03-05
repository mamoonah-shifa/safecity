<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $tables = [
            'rpt_all_location_daily_summeries',
            'rpt_all_location_hourly_summeries',
            'rpt_all_location_monthly_summeries',
            'rpt_all_location_yearly_summeries',
            'rpt_location_daily_summeries',
            'rpt_location_hourly_summeries',
            'rpt_location_monthly_summeries',
            'rpt_location_yearly_summeries',
        ];

        $columnsToDelete = [
            'vehicle_count_change_percent',
            'violation_critical_change_percent',
            'violation_minor_change_percent',
            'vehicle_action_count_change_percent',
        ];

        $renameMap = [
            'violation_criminal'                   => 'vt_count_1',
            'violation_excise'                     => 'vt_count_2',
            'violation_num_plate_mismatched'       => 'vt_count_3',
            'violation_stolen'                     => 'vt_count_4',
            'violation_snatched'                   => 'vt_count_5',
            'violation_burned'                     => 'vt_count_6',
            'violation_wanted'                     => 'vt_count_7',
            'violation_made_mismatched'            => 'vt_count_8',
            'violation_seat_belt'                  => 'vt_count_9',
            'violation_mobile_use'                 => 'vt_count_10',
            'violation_vehicle_type_mismatched'    => 'vt_count_11',
            'violation_not_registered_afr'         => 'vt_count_12',
            'violation_not_registered_apl'         => 'vt_count_13',
            'violation_unknown'                    => 'vt_count_14',
            'violation_fr_arming'                  => 'vt_count_15',
            'violation_government_arming'          => 'vt_count_16',
            'violation_avlc_recovered'             => 'vt_count_17',
            'violation_other_province_num_plate'   => 'vt_count_18',
            'violation_over_speeding'              => 'vt_count_19',
            'violation_jumping_red_light'          => 'vt_count_20',
            'violation_jumping_stop_light'         => 'vt_count_21',
            'violation_lane_line_usage'            => 'vt_count_22',
            'violation_without_helmet'             => 'vt_count_23',
            'violation_wrong_direction'            => 'vt_count_24',
            'violation_bus_lane_driving'           => 'vt_count_25',
            'violation_sudden_lane_change'         => 'vt_count_26',
            'violation_illegal_parking'            => 'vt_count_27',
            'violation_cad_arming'                 => 'vt_count_28',
            'violation_total_anpr'                 => 'vt_count_29',
            'violation_model_mismatch'             => 'vt_count_30',
            'violation_ctd_redbook'                => 'vt_count_31',
            'violation_ctd_blackbook'              => 'vt_count_32',
            'violation_ctd_graybook'               => 'vt_count_33',
            'violation_color_mismatched'           => 'vt_count_34',
        ];

        foreach ($tables as $tableName) {
            Schema::table($tableName, function (Blueprint $table) use (
                $tableName,
                $columnsToDelete,
                $renameMap
            ) {

                //DELETE percent columns FIRST
                foreach ($columnsToDelete as $col) {
                    if (Schema::hasColumn($tableName, $col)) {
                        $table->dropColumn($col);
                    }
                }

                //Rename old columns -> vt_count_1..34
                foreach ($renameMap as $old => $new) {
                    if (Schema::hasColumn($tableName, $old)) {
                        $table->renameColumn($old, $new);
                    }
                }

                //Add vt_count_35 -> vt_count_50
                $afterColumn = 'vt_count_34';

                for ($i = 35; $i <= 50; $i++) {
                    $col = "vt_count_$i";

                    if (!Schema::hasColumn($tableName, $col)) {
                        $table->integer($col)
                            ->default(0)
                            ->after($afterColumn);
                    }

                    $afterColumn = $col;
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $tables = [
            'rpt_all_location_daily_summeries',
            'rpt_all_location_hourly_summeries',
            'rpt_all_location_monthly_summeries',
            'rpt_all_location_yearly_summeries',
            'rpt_location_daily_summeries',
            'rpt_location_hourly_summeries',
            'rpt_location_monthly_summeries',
            'rpt_location_yearly_summeries',
        ];

        $reverseRenameMap = [
            'vt_count_1'  => 'violation_criminal',
            'vt_count_2'  => 'violation_excise',
            'vt_count_3'  => 'violation_num_plate_mismatched',
            'vt_count_4'  => 'violation_stolen',
            'vt_count_5'  => 'violation_snatched',
            'vt_count_6'  => 'violation_burned',
            'vt_count_7'  => 'violation_wanted',
            'vt_count_8'  => 'violation_made_mismatched',
            'vt_count_9'  => 'violation_seat_belt',
            'vt_count_10' => 'violation_mobile_use',
            'vt_count_11' => 'violation_vehicle_type_mismatched',
            'vt_count_12' => 'violation_not_registered_afr',
            'vt_count_13' => 'violation_not_registered_apl',
            'vt_count_14' => 'violation_unknown',
            'vt_count_15' => 'violation_fr_arming',
            'vt_count_16' => 'violation_government_arming',
            'vt_count_17' => 'violation_avlc_recovered',
            'vt_count_18' => 'violation_other_province_num_plate',
            'vt_count_19' => 'violation_over_speeding',
            'vt_count_20' => 'violation_jumping_red_light',
            'vt_count_21' => 'violation_jumping_stop_light',
            'vt_count_22' => 'violation_lane_line_usage',
            'vt_count_23' => 'violation_without_helmet',
            'vt_count_24' => 'violation_wrong_direction',
            'vt_count_25' => 'violation_bus_lane_driving',
            'vt_count_26' => 'violation_sudden_lane_change',
            'vt_count_27' => 'violation_illegal_parking',
            'vt_count_28' => 'violation_cad_arming',
            'vt_count_29' => 'violation_total_anpr',
            'vt_count_30' => 'violation_model_mismatch',
            'vt_count_31' => 'violation_ctd_redbook',
            'vt_count_32' => 'violation_ctd_blackbook',
            'vt_count_33' => 'violation_ctd_graybook',
            'vt_count_34' =>  'violation_color_mismatched',              
        ];

        foreach ($tables as $tableName) {
            Schema::table($tableName, function (Blueprint $table) use ($tableName, $reverseRenameMap) {

                //Drop vt_count_35 -> vt_count_50
                for ($i = 35; $i <= 50; $i++) {
                    $col = "vt_count_$i";
                    if (Schema::hasColumn($tableName, $col)) {
                        $table->dropColumn($col);
                    }
                }

                //Rename vt_count_1 -> vt_count_34 back to original names
                foreach ($reverseRenameMap as $vt => $original) {
                    if (Schema::hasColumn($tableName, $vt)) {
                        $table->renameColumn($vt, $original);
                    }
                }
            });
        }
    }
};
