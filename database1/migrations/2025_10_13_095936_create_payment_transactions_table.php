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
        Schema::create('payment_transactions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('voter_registration_id')->constrained()->cascadeOnDelete();

            // // Links to membership_types table
            // $table->foreignId('payment_type_id')->nullable()->constrained('membership_types')->nullOnDelete();

            $table->decimal('amount', 12, 2)->default(0);
            $table->enum('status', ['success', 'failed'])->default('failed');
            $table->string('transaction_reference')->unique()->nullable();

            // ✅ Foreign key to payment_methods
            // $table->unsignedBigInteger('payment_method_id')->nullable()->index();
            $table->foreignId('payment_method_id')->nullable()->constrained('payment_methods')->nullOnDelete();

            $table->timestamp('payment_date')->nullable();
            $table->text('notes')->nullable();
            $table->json('provider_response')->nullable();

            $table->timestamps();
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payment_transactions');
    }
};
