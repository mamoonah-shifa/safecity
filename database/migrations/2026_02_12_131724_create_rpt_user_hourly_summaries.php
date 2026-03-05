<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private array $userTables = [
        'rpt_user_hourly_summaries',
        'rpt_user_daily_summaries',
        'rpt_user_monthly_summaries',
        'rpt_user_yearly_summaries',
    ];

    private array $allTables = [
        'rpt_all_user_hourly_summaries',
        'rpt_all_user_daily_summaries',
        'rpt_all_user_monthly_summaries',
        'rpt_all_user_yearly_summaries',
    ];

    public function up(): void
    {
        $maxViolationTypes = 50;

        foreach ($this->userTables as $tableName) {
            Schema::create($tableName, function (Blueprint $table) use ($tableName, $maxViolationTypes) {
                $table->id();
                $table->date('date')->index();
                $table->integer('year')->index();
                $table->integer('month')->index();
                $table->integer('day')->nullable()->index();
                $table->integer('hour')->nullable()->index();
                $table->unsignedBigInteger('user_id')->index();
                $table->string('user_name', 191)->nullable();
                $table->integer('total_violation_count')->default(0);
                $table->integer('total_ack_count')->default(0);
                $table->integer('total_action_count')->default(0);

                for ($i = 1; $i <= $maxViolationTypes; $i++) {
                    $table->integer("vt_count_{$i}")->default(0)->comment("Violation Type {$i} received");
                    $table->integer("vt_ack_count_{$i}")->default(0)->comment("Violation Type {$i} acknowledged");
                    $table->integer("vt_ac_{$i}")->default(0)->comment("Violation Type {$i} action taken");
                }

                $table->timestamps();
                if (str_contains($tableName, 'hourly')) {
                    $table->unique(['user_id', 'date', 'hour']);
                } elseif (str_contains($tableName, 'daily')) {
                    $table->unique(['user_id', 'date']);
                } elseif (str_contains($tableName, 'monthly')) {
                    $table->unique(['user_id', 'year', 'month']);
                } elseif (str_contains($tableName, 'yearly')) {
                    $table->unique(['user_id', 'year']);
                }
            });
        }

        foreach ($this->allTables as $tableName) {
            Schema::create($tableName, function (Blueprint $table) use ($tableName, $maxViolationTypes) {
                $table->id();
                $table->date('date')->index();
                $table->integer('year')->index();
                $table->integer('month')->index();
                $table->integer('day')->nullable()->index();
                $table->integer('hour')->nullable()->index();
                $table->integer('total_violation_count')->default(0);
                $table->integer('total_ack_count')->default(0);
                $table->integer('total_action_count')->default(0);

                for ($i = 1; $i <= $maxViolationTypes; $i++) {
                    $table->integer("vt_count_{$i}")->default(0);
                    $table->integer("vt_ack_count_{$i}")->default(0);
                    $table->integer("vt_ac_{$i}")->default(0);
                }

                $table->timestamps();
                if (str_contains($tableName, 'hourly')) {
                    $table->unique(['date', 'hour']);
                } elseif (str_contains($tableName, 'daily')) {
                    $table->unique(['date']);
                } elseif (str_contains($tableName, 'monthly')) {
                    $table->unique(['year', 'month']);
                } elseif (str_contains($tableName, 'yearly')) {
                    $table->unique(['year']);
                }
            });
        }
    }

    public function down(): void
    {
        $tables = array_merge($this->userTables, $this->allTables);
        foreach ($tables as $tableName) {
            Schema::dropIfExists($tableName);
        }
    }
};
