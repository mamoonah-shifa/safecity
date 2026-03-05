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
        Schema::table('users', function (Blueprint $table) {
            $table->json('feature_ids')->nullable()->after('role_id_name');
            $table->json('feature_ids_name')->nullable()->after('feature_ids');
            $table->json('operation_ids')->nullable()->after('feature_ids_name');
            $table->json('operation_ids_name')->nullable()->after('operation_ids');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['feature_ids', 'feature_ids_name', 'operation_ids', 'operation_ids_name']);
        });
    }
};
