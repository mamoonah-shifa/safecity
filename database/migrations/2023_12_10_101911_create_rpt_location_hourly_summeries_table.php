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
		Schema::create('rpt_location_hourly_summeries', function (Blueprint $table) {
			$table->unique(['year', 'month', 'day', 'hour', 'location_id'], 'rpt_hrl_loc_summeries_unique');
			$table->id();
			$table->date('date')->nullable(false);
			$table->integer('year')->nullable(false);
			$table->integer('month')->nullable(false);
			$table->integer('day')->nullable(false);
			$table->integer('hour')->nullable(false);
			$table->unsignedBigInteger('location_id')->nullable(false);
			$table->string('location_id_name', 255)->nullable(false);
			$table->integer('vehicle_count')->nullable(true)->default(0);
			$table->integer('vehicle_action_count')->nullable(true)->default(0);
			$table->integer('violation_criminal')->nullable(true)->default(0);
			$table->integer('violation_excise')->nullable(true)->default(0);
			$table->integer('violation_num_plate_mismatched')->nullable(true)->default(0);
			$table->integer('violation_color_mismatched')->nullable(true)->default(0);
			$table->integer('violation_stolen')->nullable(true)->default(0);
			$table->integer('violation_made_mismatched')->nullable(true)->default(0);
			$table->integer('violation_seat_belt')->nullable(true)->default(0);
			$table->integer('violation_mobile_use')->nullable(true)->default(0);
			$table->integer('violation_critical')->nullable(true)->default(0);
			$table->integer('violation_minor')->nullable(true)->default(0);
			$table->integer('last_violation_critical')->nullable(true)->default(0);
			$table->integer('last_violation_minor')->nullable(true)->default(0);
			$table->integer('violation_vehicle_type_mismatched')->nullable(true)->default(0);
			$table->integer('violation_snatched')->nullable(true)->default(0);
			$table->integer('violation_burned')->nullable(true)->default(0);
			$table->integer('violation_wanted')->nullable(true)->default(0);
			$table->integer('vehicle_ack_count')->nullable(true)->default(0);
			$table->integer('vehicle_missed_count')->nullable(true)->default(0);
			$table->integer('violation_not_registered_afr')->nullable(true)->default(0);
			$table->integer('violation_not_registered_apl')->nullable(true)->default(0);
			$table->integer('violation_unknown')->nullable(true)->default(0);
			$table->decimal('vehicle_count_change_percent', 5, 2)->default(0);
			$table->decimal('violation_critical_change_percent', 5, 2)->default(0);
			$table->decimal('violation_minor_change_percent', 5, 2)->default(0);
			$table->decimal('vehicle_action_count_change_percent', 5, 2)->default(0);
		});
	}

	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('rpt_location_hourly_summeries');
	}
};
