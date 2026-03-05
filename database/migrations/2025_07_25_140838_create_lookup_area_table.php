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
        Schema::create('lookup_areas', function (Blueprint $table) {
            $table->id();
            $table->string('name')->nullable(true);
            $table->float('latitude', 10)->nullable(true);
            $table->float('longitude', 10)->nullable(true);
            $table->unsignedBigInteger('district_id')->nullable(true);
            $table->string('district_id_name')->nullable(true);
            $table->unsignedBigInteger('city_id')->nullable(true);
            $table->string('city_id_name')->nullable(true);
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lookup_areas');
    }
};
