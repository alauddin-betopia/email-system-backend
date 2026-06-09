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
        Schema::table('payment_transactions', function (Blueprint $table) {
            $table->string('event_id_webhook')->nullable()->after('id');
            $table->string('payment_intent_id')->nullable()->after('payment_method_stripe');
            $table->string('payment_method_stripe')->nullable()->after('event_id_webhook');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('payment_transactions', function (Blueprint $table) {
            $table->dropColumn(['event_id_webhook', 'payment_method_stripe', 'payment_intent_id']);
        });
    }
};
