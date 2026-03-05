<?php

use App\Enums\AlertType;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('violations', function (Blueprint $table) {
			$table->id();
			$table->integer('alert_type_id')->nullable(false)->default(AlertType::VECHILCE);
			$table->string('high_alert')->nullable(true)->default(false);

			$table->integer('location_id')->nullable(true);
			$table->string('location_id_name')->nullable(true);
			$table->decimal('location_lat', 11, 8)->nullable();
			$table->decimal('location_long', 11, 8)->nullable();

			$table->integer('camera_id')->nullable(true);
			$table->string('camera_id_name')->nullable(true);

			$table->string('violations_detected')->nullable();
			$table->string('extra_note')->nullable();

			$table->datetime('anpr_snapped_dt')->nullable(true);
			$table->string('anpr_reference_location_id')->nullable();
			$table->unsignedBigInteger('anpr_reference_camera_id')->nullable();
			$table->unsignedBigInteger('anpr_vehicle_speed')->nullable();
			$table->string('anpr_vehicle_numplate')->nullable();
			$table->string('anpr_vehicle_type')->nullable();
			$table->string('anpr_vehicle_color')->nullable();
			$table->string('anpr_vehicle_manufacturer')->nullable();
			$table->string('anpr_vehicle_model')->nullable(true);
			$table->string('anpr_violation_details')->nullable();
			$table->string('anpr_snapped_photo_path')->nullable();
			$table->string('anpr_numplate_photo_path')->nullable();
			$table->string('anpr_video_url')->nullable(true);

			$table->decimal('anpr_camera_1_lat', 10, 8)->nullable();
			$table->decimal('anpr_camera_1_long', 11, 8)->nullable();
			$table->decimal('anpr_camera_2_lat', 10, 8)->nullable();
			$table->decimal('anpr_camera_2_long', 11, 8)->nullable();
			$table->decimal('anpr_camera_3_lat', 10, 8)->nullable();
			$table->decimal('anpr_camera_3_long', 11, 8)->nullable();

			$table->decimal('anpr_vehicle_1_lat', 10, 8)->nullable();
			$table->decimal('anpr_vehicle_1_long', 11, 8)->nullable();
			$table->decimal('anpr_vehicle_2_lat', 10, 8)->nullable();
			$table->decimal('anpr_vehicle_2_long', 11, 8)->nullable();
			$table->decimal('anpr_vehicle_3_lat', 10, 8)->nullable();
			$table->decimal('anpr_vehicle_3_long', 11, 8)->nullable();

			$table->string('ex_book_number')->nullable();
			$table->date('ex_registration_date')->nullable();
			$table->date('ex_latest_tax_paid')->nullable();
			$table->string('ex_chassis_number')->nullable();
			$table->string('ex_manufacturer_name')->nullable();
			$table->string('ex_engine_number')->nullable();
			$table->string('ex_model_year')->nullable();
			$table->string('ex_color')->nullable();
			$table->string('ex_anpr_vehicle_type')->nullable();
			$table->string('ex_owner_name')->nullable();
			$table->string('ex_owner_address')->nullable();
			$table->string('ex_owner_mobile_number')->nullable();
			$table->string('ex_owner_type')->nullable();
			$table->string('ex_cplc_status')->nullable();

			$table->string('cro_id')->nullable();
			$table->string('cro_criminal_name')->nullable();
			$table->decimal('cro_similarity')->nullable()->default(0);
			$table->string('cro_snapped_photo_path')->nullable();
			$table->string('cro_reference_photo_path')->nullable();
			$table->integer('cro_age')->nullable();
			$table->string('cro_gender')->nullable();
			$table->string('cro_details')->nullable();

			$table->string('violation_ids')->nullable(true);
			$table->string('violation_ids_name')->nullable(true);
			$table->integer('violations_count')->nullable();
			$table->string('violation_details')->nullable(true);

			$table->integer('latest_action_id')->nullable(true);
			$table->string('latest_action_id_name')->nullable(true);
			$table->string('latest_action_remarks')->nullable(true);
			$table->json('latest_action_medias')->nullable(true);
			$table->unsignedBigInteger('latest_action_user_id')->nullable(true);
			$table->string('latest_action_user_id_name')->nullable(true);
			$table->dateTime('latest_action_dt')->nullable(true);

			$table->integer('latest_ack_user_id')->nullable(true);
			$table->string('latest_ack_user_id_name')->nullable(true);
			$table->dateTime('latest_ack_dt')->nullable(true);

			$table->integer('latest_reviewed_by_user_id')->nullable(true);
			$table->string('latest_reviewed_by_user_id_name')->nullable(true);
			$table->dateTime('latest_reviewed_datetime')->nullable(true);
			$table->boolean('is_reviewed')->default(false);

			$table->integer('vehicle_action_count')->default(0);
			$table->integer('vehicle_ack_count')->default(0);
			$table->integer('vehicle_missed_count')->default(0);

			$table->json('missed_location_ids')->nullable(true);
			$table->json('forward_location_ids')->nullable(true);


			$table->json('feed_data')->nullable(true);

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
		Schema::drop('violations');
	}
};
