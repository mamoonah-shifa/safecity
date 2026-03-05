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
        Schema::create('user_ping_alerts', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('receiver_user_id')->nullable(true);
            $table->string('receiver_user_id_name')->nullable(true);
            $table->unsignedBigInteger('sender_user_id')->nullable(true);
            $table->string('sender_user_id_name')->nullable(true);
            $table->dateTime('ping_ack_datetime')->nullable(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_ping_alerts');
    }
};
