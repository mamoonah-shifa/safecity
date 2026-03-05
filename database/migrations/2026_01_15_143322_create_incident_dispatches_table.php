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
        Schema::create('incident_dispatches', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('incident_id');
            $table->enum('respondent_type', [
                'police',
                'ambulance',
                'fire',
                'rescue'
            ]);
            $table->unsignedBigInteger('respondent_unit_id')->nullable();
            $table->unsignedBigInteger('respondent_user_id')->nullable();
            $table->enum('status', [
                'dispatched',
                'acknowledged',
                'on_site',
                'completed',
                'cancelled'
            ])->default('dispatched');
            $table->dateTime('dispatched_at')->nullable();
            $table->dateTime('acknowledged_at')->nullable();
            $table->dateTime('on_site_at')->nullable();
            $table->dateTime('completed_at')->nullable();
            $table->text('dispatch_notes')->nullable();
            $table->unsignedBigInteger('created_by_user_id')->nullable();
            $table->timestamps();
            $table->index('incident_id');
            $table->index('respondent_type');
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('incident_dispatches');
    }
};
