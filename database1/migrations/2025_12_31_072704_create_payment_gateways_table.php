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
        Schema::create('payment_gateways', function (Blueprint $table) {
            $table->id();
            
            // Unique fields implicitly indexed
            $table->string('code')->unique()->nullable();
            $table->string('uuid')->unique()->nullable();

            
            $table->string('gateway_name')->unique(); // stripe, paypal, bkash, nagad
            $table->string('label')->nullable();
            
            // 🔐 Encrypted JSONB credentials
            $table->jsonb('credentials');
            
            $table->boolean('is_active')->default(true);
            $table->boolean('is_default')->default(false);
            
            $table->string('mode')->default('sandbox'); // live | sandbox
            
            $table->foreignId('user_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();

            $table->timestamps();
            $table->softDeletes();
            // $table->unique(['user_id', 'gateway_name', 'mode']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payment_gateways');
    }
};
