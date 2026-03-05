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
        Schema::table('lookup_violation_actions', function (Blueprint $table) {
            $table->boolean('remark_mandatory')->default(false)->after('violation_detail');
            $table->boolean('photo_mandatory')->default(false)->after('remark_mandatory');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('lookup_violation_actions', function (Blueprint $table) {
            $table->dropColumn(['remark_mandatory', 'photo_mandatory']);
        });
    }
};
