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
        Schema::table('lookup_shifts', function (Blueprint $table) {
            if (Schema::hasColumn('lookup_shifts', 'name')) {
                $table->dropColumn('name');
            }

            $table->time('shift_start_time')->nullable()->after('id');
            $table->time('shift_end_time')->nullable()->after('shift_start_time');
        });

        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'shift_id_name')) {
                $table->dropColumn('shift_id_name');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'shift_id_name')) {
                $table->string('shift_id_name')->nullable()->after('shift_id');
            }
        });
        Schema::table('lookup_shifts', function (Blueprint $table) {
            $table->dropColumn(['shift_start_time', 'shift_end_time']);
            if (!Schema::hasColumn('lookup_shifts', 'name')) {
                $table->string('name')->nullable()->after('id');
            }
        });
    }
};
