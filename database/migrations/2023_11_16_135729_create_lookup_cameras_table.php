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
        Schema::create('cameras', function (Blueprint $table) {
            $table->id();
            $table->string('reference_camera_id', 100)->nullable(false);
            $table->string('name', 100)->unique();
            $table->unsignedBigInteger('location_id')->nullable(true);
            $table->string('location_id_name')->nullable(true);
            $table->unsignedInteger('state_id');
            $table->string('state_id_name');
            $table->unsignedInteger('district_id')->nullable(true);
            $table->string('district_id_name');
            $table->unsignedBigInteger('city_id')->nullable(true);
            $table->string('city_id_name')->nullable(true);
            $table->unsignedBigInteger('area_id')->nullable(true);
            $table->string('area_id_name')->nullable(true);
            // $table->boolean('is_active')->nullable(false)->default(false);
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cameras');
    }
};
