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
        Schema::create('campaign_schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('campaign_id')
                ->references('id')->on('campaigns')
                ->cascadeOnDelete();

            $table->string('schedule_type');
            $table->timestamp('scheduled_at')->nullable();

            $table->string('recurring_type')->nullable();

            $table->string('recur_datetime')->nullable();
            $table->string('timezone')->default('UTC');

            $table->boolean('status')->default(1); // active/inactive

            $table->string('next_run_at')->nullable();
            // Index for scheduler lookup
            $table->index(['status', 'next_run_at']);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('campaign_schedules');
    }
};
