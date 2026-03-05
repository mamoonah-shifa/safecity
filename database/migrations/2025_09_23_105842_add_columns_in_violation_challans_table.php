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
        Schema::table('violation_challans', function (Blueprint $table) {
            $table->string('anpr_snapped_photo_path')->nullable();
            $table->string('anpr_numplate_photo_path')->nullable();
            $table->string('anpr_snapped_photo_path_origin')->nullable();
            $table->string('anpr_numplate_photo_path_origin')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('violation_challans', function (Blueprint $table) {
            $table->dropColumn(['anpr_snapped_photo_path', 'anpr_numplate_photo_path', 'anpr_snapped_photo_path_origin', 'anpr_numplate_photo_path_origin']);
        });
    }
};
