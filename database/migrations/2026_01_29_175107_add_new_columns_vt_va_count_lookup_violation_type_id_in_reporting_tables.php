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

        foreach ($tables as $tableName) {
            Schema::table($tableName, function (Blueprint $table) {

                if (Schema::hasColumn($table->getTable(), 'vehicle_action_count')) {
                    $table->dropColumn('vehicle_action_count');
                }

                // Add vt_va_count_1 -> vt_va_count_50

                $afterColumn = null;

                for ($i = 1; $i <= 50; $i++) {
                    $column = "vt_va_count_$i";

                    if (!Schema::hasColumn($table->getTable(), $column)) {

                        if ($afterColumn) {
                            $table->integer($column)
                                ->default(0)
                                ->after($afterColumn);
                        } else {
                            // first column (no AFTER)
                            $table->integer($column)
                                ->default(0);
                        }
                    }

                    $afterColumn = $column;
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

        foreach ($tables as $tableName) {
            Schema::table($tableName, function (Blueprint $table) {

                //Drop vt_va_count_1 -> vt_va_count_50
                for ($i = 1; $i <= 50; $i++) {
                    $column = "vt_va_count_$i";

                    if (Schema::hasColumn($table->getTable(), $column)) {
                        $table->dropColumn($column);
                    }
                }

                if (!Schema::hasColumn($table->getTable(), 'vehicle_action_count')) {
                    $table->integer('vehicle_action_count')->default(0);
                }
            });
        }
    }
};
