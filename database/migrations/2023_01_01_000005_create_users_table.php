<?php

use App\Enums\UserStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('global_id')->nullable(true);
            $table->integer('user_type_id')->nullable(false);
            $table->string('username')->nullable(false)->unique();
            $table->string('full_name')->nullable(false);
            $table->string('email')->nullable(false)->unique();
            $table->string('password');
            $table->string('dial_code', 5)->nullable(true);
            $table->string('mobile_number', 20)->nullable(true);
            $table->boolean('mobile_otp_verified')->nullable(true)->default(false);
            $table->boolean('email_otp_verified')->nullable(true)->default(false);
            $table->timestamp('email_verified_at')->nullable(true);
            $table->string('email_otp_code', 6)->nullable(true);
            $table->string('mobile_otp_code', 6)->nullable(true);
            $table->string('address')->nullable(true);
            $table->boolean('is_active')->nullable(true)->default(true);
            $table->boolean('is_block')->nullable(true)->default(false);
            $table->enum('status', ['active', 'inactive'])->nullable(false)->default(UserStatus::ACTIVE);
            $table->string('fcm_token', 250)->nullable(true);
            $table->text('reset_code')->nullable(true);
            $table->unsignedBigInteger('role_id')->nullable(false)->default(0);
            $table->string('role_id_name', 30)->nullable(true);
            $table->json('location_ids')->nullable(true);
            $table->json('location_ids_name')->nullable(true);
            $table->time('shift_start_time')->nullable(true);
            $table->time('shift_end_time')->nullable(true);
            $table->timestamp('last_login')->nullable(true);
            $table->timestamp('last_logout')->nullable(true);
            $table->string('extension')->nullable(true);
            $table->float('latitude', 12, 8)->nullable(true);
            $table->float('longitude', 12, 8)->nullable(true);
            $table->boolean('ws_is_active')->nullable(true);
            $table->dateTime('ws_connection_on')->nullable(true);
            $table->dateTime('ws_connection_off')->nullable(true);
            $table->dateTime('ws_connection_start_time')->nullable(true);
            $table->dateTime('ws_connection_end_time')->nullable(true);
            $table->dateTime('ping_ack_datetime')->nullable(true);
            $table->rememberToken();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('users');
    }
};
