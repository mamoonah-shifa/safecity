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

            $table->string('username', 100)
                ->nullable()
                ->change();

            $table->string('phone_otp_code')->nullable();
            $table->boolean('phone_otp_verified')->default(false);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('user_signup', function (Blueprint $table) {

            $table->dropColumn([
                'username',
                'phone_otp_code',
                'phone_otp_verified'
            ]);
        });
    }
};
