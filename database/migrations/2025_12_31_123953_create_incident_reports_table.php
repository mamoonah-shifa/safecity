<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('incident_reports', function (Blueprint $table) {
            $table->id();
            $table->string('incident_number')->unique();
            // $table->unsignedBigInteger('incident_type_id')->nullable();
            $table->string('incident_title')->nullable();
            $table->text('incident_description')->nullable(); //
            $table->dateTime('incident_datetime')->nullable();
            $table->dateTime('reported_at')->nullable();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->string('address_description')->nullable();
            $table->string('nearest_landmark')->nullable();
            $table->unsignedBigInteger('reported_by_user_id')->nullable();
            $table->boolean('is_anonymous')->nullable();
            $table->string('reporter_full_name')->nullable();
            $table->string('reporter_dial_code')->nullable();
            $table->string('reporter_contact_number')->nullable();
            $table->string('reporter_gender')->nullable();
            $table->string('reporter_age')->nullable();
            $table->string('reporter_height')->nullable();
            $table->string('media_path')->nullable();
            $table->string('source')->default('citizen_app');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('incident_reports');
    }
};
