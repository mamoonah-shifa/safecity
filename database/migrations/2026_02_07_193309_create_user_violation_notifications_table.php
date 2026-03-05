<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('user_violation_notifications', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('violation_id');
            $table->unsignedBigInteger('user_id');
            $table->string('user_name');
            $table->dateTime('notified_at')->default(DB::raw('CURRENT_TIMESTAMP'));
            $table->dateTime('acknowledged_at')->nullable();
            $table->dateTime('action_taken_at')->nullable();
            $table->string('action_remarks')->nullable();
            $table->longText('action_medias')->nullable();
            $table->timestamps();
            $table->unique(['violation_id', 'user_id'], 'uq_violation_user');
            $table->foreign('violation_id')
                ->references('id')
                ->on('violations')
                ->onDelete('cascade');
            $table->foreign('user_id')
                ->references('id')
                ->on('users')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_violation_notifications');
    }
};
