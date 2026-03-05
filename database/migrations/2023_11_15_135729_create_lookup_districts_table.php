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
        Schema::create('lookup_districts', function (Blueprint $table) {
            $table->id();
            $table->string('name')->nullable(true);
            $table->unsignedBigInteger('country_id')->nullable(true);
            $table->string('country_id_name')->nullable(true);
            $table->unsignedBigInteger('state_id')->nullable(true);
            $table->string('state_id_name')->nullable(true);
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lookup_districts');
    }
};
