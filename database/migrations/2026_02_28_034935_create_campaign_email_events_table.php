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
         Schema::create('campaign_email_events', function (Blueprint $table) {
            $table->bigIncrements('id');

            // idempotency key (dedupe retries)
            // $table->string('event_id', 64)->unique()->nullable();

            $table->string('message_id')->index()->nullable();
            $table->string('event_type')->index()->nullable();

            $table->string('recipient_email')->index()->nullable();

            $table->timestampTz('event_time')->index()->nullable();

            $table->unsignedBigInteger('campaign_id')->nullable()->index()->nullable();
            // $table->unsignedBigInteger('email_id')->nullable()->index()->nullable();
            $table->unsignedBigInteger('contact_id')->nullable()->index()->nullable();

            $table->jsonb('payload')->nullable();

            $table->timestampTz('created_at')->useCurrent()->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('campaign_email_events');
    }
};
