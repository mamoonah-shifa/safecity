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
                $table->boolean('is_dashboard_preview')
                    ->default(true)
                    ->after('order_by');
            });
        }

        if (!Schema::hasColumn('lookup_violation_categories', 'category_type')) {
            Schema::table('lookup_violation_categories', function (Blueprint $table) {
                $table->enum('category_type', ['ANPR', 'FR'])
                    ->nullable()
                    ->after('is_dashboard_preview');
            });
        }

        if (!Schema::hasColumn('lookup_violation_types', 'is_dashboard_preview')) {
            Schema::table('lookup_violation_types', function (Blueprint $table) {
                $table->boolean('is_dashboard_preview')
                    ->default(true)
                    ->after('color_code');
            });
        }
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('lookup_violation_categories', 'category_type')) {
            Schema::table('lookup_violation_categories', function (Blueprint $table) {
                $table->dropColumn('category_type');
            });
        }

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
