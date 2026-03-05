<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('cad_arming', function (Blueprint $table) {
            $table->id();
            $table->integer('violation_category_id')->nullable();
            $table->string('violation_category_id_name')->nullable();
            $table->integer('violation_subcategory_id')->nullable();
            $table->string('violation_subcategory_id_name')->nullable();
            $table->string('num_plate')->nullable();
            $table->integer('vehicle_manufacture_id')->nullable();
            $table->string('vehicle_manufacture_id_name')->nullable();
            $table->text('reason')->nullable();
            $table->string('model')->nullable();
            $table->unsignedBigInteger('vehicle_color_id')->nullable();
            $table->string('vehicle_color_id_name')->nullable();
            $table->enum('priority', ['low', 'medium', 'high', 'critical'])->default('low')->nullable();
            $table->enum('status', ['armed', 'disarmed', 'pending'])->default('pending')->nullable();
            $table->integer('created_by_user_id')->nullable();
            $table->string('created_by_user_id_name')->nullable();
            $table->integer('updated_by_user_id')->nullable();
            $table->string('updated_by_user_id_name')->nullable();
            $table->integer('armed_by_user_id')->nullable();
            $table->string('armed_by_user_id_name')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cad_arming');
    }
};
