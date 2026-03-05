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
        Schema::create('violation_challans', function (Blueprint $table) {
            $table->id();
            $table->string('challan_issued_by')->nullable(true);
            $table->string('challan_number')->unique()->nullable(true);
            $table->enum('challan_status', ['pending', 'paid', 'overdue'])->default('pending');
            $table->string('challan_amount')->nullable(true)->default(0);
            $table->string('challan_fine')->nullable(true)->default(0);
            $table->string('challan_discount')->nullable(true)->default(0);
            $table->string('challan_paid_amount')->nullable(true)->default(0);
            $table->string('challan_due_amount')->nullable(true)->default(0);
            $table->string('challan_payment_status')->nullable(true)->default('unpaid');
            $table->string('challan_payment_method')->nullable(true)->default('cash');
            $table->string('challan_payment_reference')->nullable(true);
            $table->string('challan_payment_date')->nullable(true);
            $table->string('challan_payment_receipt')->nullable(true);
            $table->datetime('anpr_snapped_dt')->nullable(true);
            $table->unsignedBigInteger('vehicle_id')->nullable(true);
            $table->integer('location_id')->nullable(true);
            $table->string('location_id_name')->nullable(true);
            $table->string('reference_location_id')->nullable(true);
            $table->string('anpr_vehicle_numplate')->nullable(true);
            $table->string('anpr_vehicle_type')->nullable(true);
            $table->string('chasis_no')->nullable(true);
            $table->string('anpr_vehicle_model')->nullable(true);
            $table->string('vehicle_engine_no')->nullable(true);
            $table->string('vehicle_make')->nullable(true);
            $table->string('vehicle_manufacture')->nullable(true);
            $table->string('anpr_vehicle_speed')->nullable(true);
            $table->string('anpr_vehicle_color')->nullable(true);
            $table->string('vehicle_owner_name')->nullable(true);
            $table->string('vehicle_owner_address')->nullable(true);
            $table->string('vehicle_owner_mobile')->nullable(true);
            $table->string('vehicle_owner_email')->nullable(true);
            $table->string('vehicle_owner_city')->nullable(true);
            $table->string('vehicle_owner_state')->nullable(true);
            $table->string('vehicle_owner_country')->nullable(true);
            $table->json('violations')->nullable();
            $table->string('vehicle_owner_cnic')->nullable(true);
            $table->integer('violations_count')->nullable(true);
            $table->string('full_image_path')->nullable();
            $table->string('ex_cplc_status')->nullable();
            $table->string('tracs')->nullable(true);
            $table->unsignedBigInteger('psid')->nullable(true);
            $table->integer('black_points')->nullable(true);
            $table->string('License')->nullable(true);
            $table->timestamp('issue_date')->nullable();
            $table->dateTime('due_date')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('violation_challans');
    }
};
