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
            $table->integer('violation_ctd_redbook')->default(0);
            $table->integer('violation_ctd_blackbook')->default(0);
            $table->integer('violation_ctd_graybook')->default(0);
        });
        Schema::table('rpt_all_location_hourly_summeries', function (Blueprint $table) {
            $table->integer('violation_ctd_redbook')->default(0);
            $table->integer('violation_ctd_blackbook')->default(0);
            $table->integer('violation_ctd_graybook')->default(0);
        });
        Schema::table('rpt_all_location_monthly_summeries', function (Blueprint $table) {
            $table->integer('violation_ctd_redbook')->default(0);
            $table->integer('violation_ctd_blackbook')->default(0);
            $table->integer('violation_ctd_graybook')->default(0);
        });
        Schema::table('rpt_all_location_yearly_summeries', function (Blueprint $table) {
            $table->integer('violation_ctd_redbook')->default(0);
            $table->integer('violation_ctd_blackbook')->default(0);
            $table->integer('violation_ctd_graybook')->default(0);
        });
        Schema::table('rpt_location_daily_summeries', function (Blueprint $table) {
            $table->integer('violation_ctd_redbook')->default(0);
            $table->integer('violation_ctd_blackbook')->default(0);
            $table->integer('violation_ctd_graybook')->default(0);
        });
        Schema::table('rpt_location_hourly_summeries', function (Blueprint $table) {
            $table->integer('violation_ctd_redbook')->default(0);
            $table->integer('violation_ctd_blackbook')->default(0);
            $table->integer('violation_ctd_graybook')->default(0);
        });
        Schema::table('rpt_location_monthly_summeries', function (Blueprint $table) {
            $table->integer('violation_ctd_redbook')->default(0);
            $table->integer('violation_ctd_blackbook')->default(0);
            $table->integer('violation_ctd_graybook')->default(0);
        });
        Schema::table('rpt_location_yearly_summeries', function (Blueprint $table) {
            $table->integer('violation_ctd_redbook')->default(0);
            $table->integer('violation_ctd_blackbook')->default(0);
            $table->integer('violation_ctd_graybook')->default(0);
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
            'violation_ctd_redbook',
            'violation_ctd_blackbook',
            'violation_ctd_graybook'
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
