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
        if (!Schema::hasColumn('lookup_violation_categories', 'is_dashboard_preview')) {
            Schema::table('lookup_violation_categories', function (Blueprint $table) {
                $table->boolean('is_dashboard_preview')->default(true)->after('order_by');
            });
        }

        Schema::table('lookup_violation_types', function (Blueprint $table) {
            if (!Schema::hasColumn('lookup_violation_types', 'is_dashboard_preview')) {
                $table->boolean('is_dashboard_preview')->default(true);
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('lookup_violation_categories', 'is_dashboard_preview')) {
            Schema::table('lookup_violation_categories', function (Blueprint $table) {
                $table->dropColumn('is_dashboard_preview');
            });
        }

        if (Schema::hasColumn('lookup_violation_types', 'is_dashboard_preview')) {
            Schema::table('lookup_violation_types', function (Blueprint $table) {
                $table->dropColumn('is_dashboard_preview');
            });
        }
    }
};
