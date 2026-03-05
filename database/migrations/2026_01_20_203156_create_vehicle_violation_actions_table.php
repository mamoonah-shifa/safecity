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
        Schema::create('vehicle_violation_actions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('vehicle_violation_id');
            $table->unsignedBigInteger('violation_action_id');
            $table->text('remarks')->nullable(); 
            $table->json('medias')->nullable(); 
            $table->unsignedBigInteger('user_id')->nullable(); 
            $table->string('user_name')->nullable(); 
            $table->json('missed_location_ids')->nullable(); 
            $table->timestamp('action_dt')->nullable(); 

            $table->timestamps();

            $table->foreign('vehicle_violation_id')
                ->references('id')
                ->on('violations')
                ->cascadeOnDelete();

            $table->foreign('violation_action_id')
                ->references('id')
                ->on('lookup_violation_actions')
                ->cascadeOnDelete();

            $table->unique(
                ['vehicle_violation_id', 'violation_action_id'],
                'vehicle_violation_action_unique'
            );
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vehicle_violation_actions');
    }
};
