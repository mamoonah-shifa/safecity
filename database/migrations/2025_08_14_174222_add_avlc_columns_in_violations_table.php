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
        Schema::table('violations', function (Blueprint $table) {
            $table->string('avlc_crime')->nullable();
            $table->string('avlc_status')->nullable();
            $table->string('avlc_fir_num')->nullable();
            $table->date('avlc_fir_date')->nullable(); // ✅ Changed to date
            $table->string('avlc_police_station')->nullable();
            $table->string('avlc_registration_num')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('violations', function (Blueprint $table) {
            //
        });
    }
};
