<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('rpt_all_location_monthly_summeries', function (Blueprint $table) {
            $table->integer('vehicle_ack_count')->default(0)->after('vehicle_action_count');
            $table->integer('vehicle_missed_count')->default(0)->after('vehicle_ack_count');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('rpt_all_location_monthly_summeries', function (Blueprint $table) {
            $table->dropColumn(['vehicle_ack_count', 'vehicle_missed_count']);
        });
    }
};
