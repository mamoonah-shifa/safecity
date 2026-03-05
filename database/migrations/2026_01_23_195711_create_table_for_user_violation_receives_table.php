<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('user_violation_receives', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('violation_id')->constrained('violations')->cascadeOnDelete();
            $table->timestamp('received_at')->useCurrent();
            $table->boolean('is_read')->default(false);
            $table->timestamps();
            $table->unique(['user_id', 'violation_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_violation_receives');
    }
};
