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
        Schema::table('violations', function (Blueprint $table) {
            $table->string('anpr_snapped_photo_path_origin')->nullable()->after('anpr_snapped_photo_path');
            $table->string('anpr_numplate_photo_path_origin')->nullable()->after('anpr_numplate_photo_path');
            $table->string('cro_snapped_photo_path_origin')->nullable()->after('cro_snapped_photo_path');
            $table->string('cro_reference_photo_path_origin')->nullable()->after('cro_reference_photo_path');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('violations', function (Blueprint $table) {
            $table->dropColumn('anpr_snapped_photo_path_origin');
            $table->dropColumn('anpr_numplate_photo_path_origin');
            $table->dropColumn('cro_snapped_photo_path_origin');
            $table->dropColumn('cro_reference_photo_path_origin');
        });
    }
};
