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
        Schema::create('hik_event_feed', function (Blueprint $table) {
            $table->id();
            $table->json('hik_feed')->nullable();
            $table->json('cad_request_body')->nullable();
            $table->json('cad_response_body')->nullable();
            $table->integer('cad_response_code')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hik_event_feed');
    }
};
