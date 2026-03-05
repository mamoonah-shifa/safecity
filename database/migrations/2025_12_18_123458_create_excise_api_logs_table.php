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
        Schema::create('excise_api_logs', function (Blueprint $table) {
            $table->id();
            $table->string('registration_no');
            $table->string('api_url')->nullable();
            $table->integer('http_status')->nullable();
            $table->boolean('is_success')->default(false);
            $table->json('response')->nullable();
            $table->text('error_message')->nullable();
            $table->decimal('response_time', 6, 2)->nullable(); // seconds
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('excise_api_logs');
    }
};
