<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLookupTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('lookup_countries', function (Blueprint $table) {
            $table->id();
            $table->string('code_alpha2', 5);
            $table->string('name', 100);
            $table->string('code_num', 10);
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->softDeletes();
            $table->timestamps();
            $table->unique(['code_alpha2', 'name', 'code_num']);
        });

        Schema::create('lookup_states', function (Blueprint $table) {
            $table->id();
            $table->string('name', 50);
            $table->string('abbreviation');
            $table->unsignedInteger('country_id');
            $table->string('country_id_name');
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->softDeletes();
            $table->timestamps();
            $table->unique(['name', 'country_id']);
        });

        Schema::create('lookup_cities', function (Blueprint $table) {
            $table->id();
            $table->string('name', 255);
            $table->unsignedInteger('country_id');
            $table->string('country_id_name');
            $table->unsignedInteger('state_id');
            $table->string('state_id_name');
            $table->unsignedInteger('district_id')->nullable(true);
            $table->string('district_id_name');
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->softDeletes();
            $table->timestamps();
            // $table->unique(['country_id', 'state_id']);
        });

    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('lookup_countries');
        Schema::dropIfExists('lookup_states');
        Schema::dropIfExists('lookup_cities');
    }
}
