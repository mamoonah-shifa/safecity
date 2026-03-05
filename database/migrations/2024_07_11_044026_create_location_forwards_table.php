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
        Schema::create('location_forwards', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('location_id')->nullable(true)->default(0);
            $table->unsignedBigInteger('forwarded_location_id')->nullable(true)->default(0);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('location_forwards');
    }
};
