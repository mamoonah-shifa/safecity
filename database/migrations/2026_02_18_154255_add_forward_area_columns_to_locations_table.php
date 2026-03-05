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
        Schema::table('locations', function (Blueprint $table) {
            $table->longText('forward_area_ids')->nullable()->after('area_id_name');
            $table->longText('forward_area_ids_name')->nullable()->after('forward_area_ids');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('locations', function (Blueprint $table) {
            $table->dropColumn([
                'forward_area_ids',
                'forward_area_ids_name'
            ]);
        });
    }
};
