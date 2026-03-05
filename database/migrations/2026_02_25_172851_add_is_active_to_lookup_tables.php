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
        Schema::table('lookup_postings', function (Blueprint $table) {
            $table->boolean('is_active')
                ->default(1)
                ->after('posting_name');
        });

        Schema::table('lookup_units', function (Blueprint $table) {
            $table->boolean('is_active')
                ->default(1)
                ->after('unit_name');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('lookup_postings', function (Blueprint $table) {
            $table->dropColumn('is_active');
        });

        Schema::table('lookup_units', function (Blueprint $table) {
            $table->dropColumn('is_active');
        });
    }
};
