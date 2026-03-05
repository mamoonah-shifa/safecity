<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (!Schema::hasColumn('rpt_all_location_yearly_summeries', 'vehicle_missed_count')) {
            DB::statement("
                ALTER TABLE rpt_all_location_yearly_summeries
                ADD COLUMN vehicle_missed_count INT DEFAULT 0 AFTER vehicle_action_count
            ");
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('rpt_all_location_yearly_summeries', 'vehicle_missed_count')) {
            Schema::table('rpt_all_location_yearly_summeries', function (Blueprint $table) {
                $table->dropColumn('vehicle_missed_count');
            });
        }
    }
};
