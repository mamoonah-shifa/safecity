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
            $table->renameColumn('posting_name', 'name');
        });

        Schema::table('lookup_units', function (Blueprint $table) {
            $table->renameColumn('unit_name', 'name');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('lookup_postings', function (Blueprint $table) {
            $table->renameColumn('name', 'posting_name');
        });

        Schema::table('lookup_units', function (Blueprint $table) {
            $table->renameColumn('name', 'unit_name');
        });
    }
};
