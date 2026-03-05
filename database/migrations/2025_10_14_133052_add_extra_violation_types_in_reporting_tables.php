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
        Schema::table('rpt_all_location_daily_summeries', function (Blueprint $table) {
            $table->integer('violation_avlc_recovered')->default(0);
            $table->integer('violation_other_province_num_plate')->default(0);
            $table->integer('violation_over_speeding')->default(0);
            $table->integer('violation_jumping_red_light')->default(0);
            $table->integer('violation_jumping_stop_light')->default(0);
            $table->integer('violation_lane_line_usage')->default(0);
            $table->integer('violation_without_helmet')->default(0);
            $table->integer('violation_wrong_direction')->default(0);
            $table->integer('violation_bus_lane_driving')->default(0);
            $table->integer('violation_sudden_lane_change')->default(0);
            $table->integer('violation_illegal_parking')->default(0);
        });
        Schema::table('rpt_all_location_hourly_summeries', function (Blueprint $table) {
            $table->integer('violation_avlc_recovered')->default(0);
            $table->integer('violation_other_province_num_plate')->default(0);
            $table->integer('violation_over_speeding')->default(0);
            $table->integer('violation_jumping_red_light')->default(0);
            $table->integer('violation_jumping_stop_light')->default(0);
            $table->integer('violation_lane_line_usage')->default(0);
            $table->integer('violation_without_helmet')->default(0);
            $table->integer('violation_wrong_direction')->default(0);
            $table->integer('violation_bus_lane_driving')->default(0);
            $table->integer('violation_sudden_lane_change')->default(0);
            $table->integer('violation_illegal_parking')->default(0);
        });
        Schema::table('rpt_all_location_monthly_summeries', function (Blueprint $table) {
            $table->integer('violation_avlc_recovered')->default(0);
            $table->integer('violation_other_province_num_plate')->default(0);
            $table->integer('violation_over_speeding')->default(0);
            $table->integer('violation_jumping_red_light')->default(0);
            $table->integer('violation_jumping_stop_light')->default(0);
            $table->integer('violation_lane_line_usage')->default(0);
            $table->integer('violation_without_helmet')->default(0);
            $table->integer('violation_wrong_direction')->default(0);
            $table->integer('violation_bus_lane_driving')->default(0);
            $table->integer('violation_sudden_lane_change')->default(0);
            $table->integer('violation_illegal_parking')->default(0);
        });
        Schema::table('rpt_all_location_yearly_summeries', function (Blueprint $table) {
            $table->integer('violation_avlc_recovered')->default(0);
            $table->integer('violation_other_province_num_plate')->default(0);
            $table->integer('violation_over_speeding')->default(0);
            $table->integer('violation_jumping_red_light')->default(0);
            $table->integer('violation_jumping_stop_light')->default(0);
            $table->integer('violation_lane_line_usage')->default(0);
            $table->integer('violation_without_helmet')->default(0);
            $table->integer('violation_wrong_direction')->default(0);
            $table->integer('violation_bus_lane_driving')->default(0);
            $table->integer('violation_sudden_lane_change')->default(0);
            $table->integer('violation_illegal_parking')->default(0);
        });
        Schema::table('rpt_location_daily_summeries', function (Blueprint $table) {
            $table->integer('violation_avlc_recovered')->default(0);
            $table->integer('violation_other_province_num_plate')->default(0);
            $table->integer('violation_over_speeding')->default(0);
            $table->integer('violation_jumping_red_light')->default(0);
            $table->integer('violation_jumping_stop_light')->default(0);
            $table->integer('violation_lane_line_usage')->default(0);
            $table->integer('violation_without_helmet')->default(0);
            $table->integer('violation_wrong_direction')->default(0);
            $table->integer('violation_bus_lane_driving')->default(0);
            $table->integer('violation_sudden_lane_change')->default(0);
            $table->integer('violation_illegal_parking')->default(0);
        });
        Schema::table('rpt_location_hourly_summeries', function (Blueprint $table) {
            $table->integer('violation_avlc_recovered')->default(0);
            $table->integer('violation_other_province_num_plate')->default(0);
            $table->integer('violation_over_speeding')->default(0);
            $table->integer('violation_jumping_red_light')->default(0);
            $table->integer('violation_jumping_stop_light')->default(0);
            $table->integer('violation_lane_line_usage')->default(0);
            $table->integer('violation_without_helmet')->default(0);
            $table->integer('violation_wrong_direction')->default(0);
            $table->integer('violation_bus_lane_driving')->default(0);
            $table->integer('violation_sudden_lane_change')->default(0);
            $table->integer('violation_illegal_parking')->default(0);
        });
        Schema::table('rpt_location_monthly_summeries', function (Blueprint $table) {
            $table->integer('violation_avlc_recovered')->default(0);
            $table->integer('violation_other_province_num_plate')->default(0);
            $table->integer('violation_over_speeding')->default(0);
            $table->integer('violation_jumping_red_light')->default(0);
            $table->integer('violation_jumping_stop_light')->default(0);
            $table->integer('violation_lane_line_usage')->default(0);
            $table->integer('violation_without_helmet')->default(0);
            $table->integer('violation_wrong_direction')->default(0);
            $table->integer('violation_bus_lane_driving')->default(0);
            $table->integer('violation_sudden_lane_change')->default(0);
            $table->integer('violation_illegal_parking')->default(0);
        });
        Schema::table('rpt_location_yearly_summeries', function (Blueprint $table) {
            $table->integer('violation_avlc_recovered')->default(0);
            $table->integer('violation_other_province_num_plate')->default(0);
            $table->integer('violation_over_speeding')->default(0);
            $table->integer('violation_jumping_red_light')->default(0);
            $table->integer('violation_jumping_stop_light')->default(0);
            $table->integer('violation_lane_line_usage')->default(0);
            $table->integer('violation_without_helmet')->default(0);
            $table->integer('violation_wrong_direction')->default(0);
            $table->integer('violation_bus_lane_driving')->default(0);
            $table->integer('violation_sudden_lane_change')->default(0);
            $table->integer('violation_illegal_parking')->default(0);
        });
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

        $columns = [
            'violation_avlc_recovered',
            'violation_other_province_num_plate',
            'violation_over_speeding',
            'violation_jumping_red_light',
            'violation_jumping_stop_light',
            'violation_lane_line_usage',
            'violation_without_helmet',
            'violation_wrong_direction',
            'violation_bus_lane_driving',
            'violation_sudden_lane_change',
            'violation_illegal_parking',
        ];

        foreach ($tables as $tableName) {
            Schema::table($tableName, function (Blueprint $table) use ($columns, $tableName) {
                foreach ($columns as $column) {
                    if (Schema::hasColumn($tableName, $column)) {
                        $table->dropColumn($column);
                    }
                }
            });
        }
    }

};
