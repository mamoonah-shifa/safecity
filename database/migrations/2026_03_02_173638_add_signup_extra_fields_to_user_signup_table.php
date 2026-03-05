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
        Schema::table('user_signup', function (Blueprint $table) {
            $table->string('vehicle_number_plate', 50)
                ->nullable()
                ->after('phone_otp_verified');

            $table->string('registration_certificate_number', 100)
                ->nullable()
                ->after('vehicle_number_plate');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('user_signup', function (Blueprint $table) {
            $table->dropColumn([
                'vehicle_number_plate',
                'registration_certificate_number'
            ]);
        });
    }
};
