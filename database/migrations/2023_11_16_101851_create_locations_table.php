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
        Schema::create('locations', function (Blueprint $table) {
            $table->id();
            $table->string('reference_location_id')->nullable(true);
            $table->string('name')->nullable(true);
            $table->float('latitude', 10)->nullable();
            $table->float('longitude', 10)->nullable();
            $table->unsignedBigInteger('district_id')->nullable(true);
            $table->string('district_id_name')->nullable(true);
            $table->unsignedBigInteger('city_id')->nullable(true);
            $table->string('city_id_name')->nullable(true);
            $table->unsignedBigInteger('area_id')->nullable(true);
            $table->string('area_id_name')->nullable(true);
            // $table->boolean('is_active')->nullable(false)->default(false);
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->integer('location_order_number')->nullable(true);
            $table->integer('forwarded_location_count')->nullable(true)->default(1);
            $table->json('forward_location_ids')->nullable(true);
            $table->json('forward_location_ids_name')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('locations');
    }
};
