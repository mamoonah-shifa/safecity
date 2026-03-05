<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('features', function (Blueprint $table) {
            $table->id();
            $table->string('name')->nullable(false)->unique();
        });

        Schema::create('feature_actions', function (Blueprint $table) {
            $table->id();
            $table->string('name')->nullable(false)->unique();
        });

        Schema::create('feature_abilities', function (Blueprint $table) {
            $table->id();
            $table->integer('feature_id')->nullable(false);
            $table->integer('feature_action_id')->nullable(false);
            $table->string('ability_tag')->nullable(false)->unique();
        });        
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('features');
        Schema::dropIfExists('feature_actions');
        Schema::dropIfExists('feature_abilities');
    }
};
