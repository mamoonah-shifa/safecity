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
        Schema::table('users', function (Blueprint $table) {
            // Posting
            $table->unsignedBigInteger('posting_id')->nullable()->after('id');
            $table->string('posting_id_name')->nullable()->after('posting_id');

            // Unit
            $table->unsignedBigInteger('unit_id')->nullable()->after('posting_id_name');
            $table->string('unit_id_name')->nullable()->after('unit_id');

            // District
            $table->unsignedBigInteger('district_id')->nullable()->after('unit_id_name');
            $table->string('district_id_name')->nullable()->after('district_id');

            $table->foreign('posting_id')
                ->references('id')
                ->on('lookup_postings')
                ->nullOnDelete()
                ->cascadeOnUpdate();

            $table->foreign('unit_id')
                ->references('id')
                ->on('lookup_units')
                ->nullOnDelete()
                ->cascadeOnUpdate();

            $table->foreign('district_id')
                ->references('id')
                ->on('lookup_districts')
                ->nullOnDelete()
                ->cascadeOnUpdate();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['posting_id']);
            $table->dropForeign(['unit_id']);
            $table->dropForeign(['district_id']);

            $table->dropColumn([
                'posting_id',
                'posting_id_name',
                'unit_id',
                'unit_id_name',
                'district_id',
                'district_id_name'
            ]);
        });
    }
};
