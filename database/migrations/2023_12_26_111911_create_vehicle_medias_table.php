<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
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
		Schema::create('vehicle_action_medias', function (Blueprint $table) {
			$table->id();
			$table->integer('violation_id')->nullable(false);
			$table->string('media_type_id')->nullable(false);
			$table->string('media_path')->nullable(false);
			$table->string('thumb_path')->nullable(true);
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
		Schema::drop('vehicle_action_medias');
	}
};
