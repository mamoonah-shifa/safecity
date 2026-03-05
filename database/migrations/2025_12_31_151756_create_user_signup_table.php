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
        Schema::create('user_signup', function (Blueprint $table) {
            $table->id();
            $table->string('full_name');
            $table->string('username')->unique();
            $table->string('email')->unique();
            $table->string('phone');
            $table->string('dial_code')->nullable();
            $table->string('cnic')->unique();
            $table->enum('gender', ['male', 'female', 'other'])->nullable();

            $table->unsignedTinyInteger('user_type_id');
            $table->boolean('status')->default(1);

            $table->string('password');

            // OTP
            $table->string('email_otp_code')->nullable();
            $table->boolean('email_otp_verified')->default(false);

            // Tokens
            $table->string('fcm_token')->nullable();
            $table->timestamp('last_login')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_signup');
    }
};
