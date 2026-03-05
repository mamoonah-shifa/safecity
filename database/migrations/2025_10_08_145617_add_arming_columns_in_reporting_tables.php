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
            $table->integer('violation_fr_arming')->default(0);
            $table->integer('violation_government_arming')->default(0);
        });
        Schema::table('rpt_all_location_hourly_summeries', function (Blueprint $table) {
            $table->integer('violation_fr_arming')->default(0);
            $table->integer('violation_government_arming')->default(0);
        });
        Schema::table('rpt_all_location_monthly_summeries', function (Blueprint $table) {
            $table->integer('violation_fr_arming')->default(0);
            $table->integer('violation_government_arming')->default(0);
        });
        Schema::table('rpt_all_location_yearly_summeries', function (Blueprint $table) {
            $table->integer('violation_fr_arming')->default(0);
            $table->integer('violation_government_arming')->default(0);
        });
        Schema::table('rpt_location_daily_summeries', function (Blueprint $table) {
            $table->integer('violation_fr_arming')->default(0);
            $table->integer('violation_government_arming')->default(0);
        });
        Schema::table('rpt_location_hourly_summeries', function (Blueprint $table) {
            $table->integer('violation_fr_arming')->default(0);
            $table->integer('violation_government_arming')->default(0);
        });
        Schema::table('rpt_location_monthly_summeries', function (Blueprint $table) {
            $table->integer('violation_fr_arming')->default(0);
            $table->integer('violation_government_arming')->default(0);
        });
        Schema::table('rpt_location_yearly_summeries', function (Blueprint $table) {
            $table->integer('violation_fr_arming')->default(0);
            $table->integer('violation_government_arming')->default(0);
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

        foreach ($tables as $tableName) {
            Schema::table($tableName, function (Blueprint $table) {
                if (Schema::hasColumn($table->getTable(), 'violation_fr_arming')) {
                    $table->dropColumn('violation_fr_arming');
                }
                if (Schema::hasColumn($table->getTable(), 'violation_government_arming')) {
                    $table->dropColumn('violation_government_arming');
                }
            });
        }
    }
};
