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
        Schema::table('incident_reports', function (Blueprint $table) {
            $table->enum('source', ['citizen_app', 'call_15', 'operator_manual', 'other'])->default('citizen_app')->change();
            $table->unsignedBigInteger('created_by_operator_id')->nullable()->after('reported_by_user_id');
            $table->string('created_by_operator_id_name')->nullable();
            $table->enum('incident_status', [
                'reported',
                'dispatched',
                'acknowledged',
                'on_site',
                'verified',
                'resolved',
                'closed',
                'cancelled'
            ])->default('reported')->after('source');
            $table->dateTime('status_updated_at')->nullable();
            $table->enum('severity', ['low', 'medium', 'high', 'critical'])->default('medium');
            $table->tinyInteger('priority')->default(3);
            $table->boolean('location_verified')->default(false);
            $table->dateTime('location_verified_at')->nullable();
            $table->decimal('verified_latitude', 10, 7)->nullable();
            $table->decimal('verified_longitude', 10, 7)->nullable();
            $table->unsignedBigInteger('verified_by_user_id')->nullable();
            $table->string('verified_by_user_id_name')->nullable();
            $table->boolean('reporter_verified')->default(false);
            $table->dateTime('reporter_verified_at')->nullable();
            $table->text('verification_notes')->nullable();
            $table->integer('sla_response_time')->nullable();
            $table->dateTime('first_response_at')->nullable();
            $table->integer('resolution_time')->nullable();
            $table->boolean('is_duplicate')->default(false);
            $table->unsignedBigInteger('duplicate_of_incident_id')->nullable();
            $table->boolean('is_false_report')->default(false);
            $table->index('incident_status');
            $table->index('severity');
            $table->index('priority');
            $table->index('reported_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('incident_reports', function (Blueprint $table) {
            $table->dropIndex(['incident_status']);
            $table->dropIndex(['severity']);
            $table->dropIndex(['priority']);
            $table->dropIndex(['reported_at']);
            $table->dropColumn([
                'created_by_operator_id',
                'incident_status',
                'status_updated_at',
                'severity',
                'priority',
                'location_verified',
                'location_verified_at',
                'verified_latitude',
                'verified_longitude',
                'verified_by_user_id',
                'reporter_verified',
                'reporter_verified_at',
                'verification_notes',
                'sla_response_time',
                'first_response_at',
                'resolution_time',
                'is_duplicate',
                'duplicate_of_incident_id',
                'is_false_report',
            ]);
        });
    }
};