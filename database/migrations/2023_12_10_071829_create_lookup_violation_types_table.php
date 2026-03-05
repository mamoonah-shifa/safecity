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
		Schema::create('lookup_violation_types', function(Blueprint $table) {
            $table->id();
			$table->string('name')->nullable(false);
			$table->decimal('fines_amount', 10, 2)->nullable();
			$table->string('fines_act', 300)->nullable();
		});
	}

	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('lookup_violation_types');
	}
};
