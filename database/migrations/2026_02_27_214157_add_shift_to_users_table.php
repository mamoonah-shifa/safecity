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
            $table->unsignedBigInteger('shift_id')->nullable()->after('id');
            $table->string('shift_id_name')->nullable()->after('shift_id');

           
            $table->foreign('shift_id')
                ->references('id')
                ->on('lookup_shifts')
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
            $table->dropForeign(['shift_id']);

            $table->dropColumn([
                'shift_id',
                'shift_id_name'
            ]);
        });
    }
};
