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
        Schema::table('lookup_violation_types', function (Blueprint $table) {
            $table->unsignedBigInteger('violation_category_id')->nullable()->after('fines_act');
            $table->string('violation_category_id_name')->nullable()->after('violation_category_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('lookup_violation_types', function (Blueprint $table) {
            // $table->dropForeign(['violation_category_id']);
            // $table->dropColumn(['violation_category_id', 'violation_category_id_name']);
            // $table->dropColumn(['violation_category_id_name', 'violation_category_id_name']);
        });
    }
};
