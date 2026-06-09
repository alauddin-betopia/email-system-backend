<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Drop the old constraint
        DB::statement("ALTER TABLE payment_transactions DROP CONSTRAINT IF EXISTS payment_transactions_status_check");

        // Add new constraint with 'pending' included
        DB::statement("ALTER TABLE payment_transactions ADD CONSTRAINT payment_transactions_status_check CHECK (status IN ('pending', 'success', 'failed'))");

        // Optional: set default value to 'pending'
        DB::statement("ALTER TABLE payment_transactions ALTER COLUMN status SET DEFAULT 'pending'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Drop updated constraint
        DB::statement("ALTER TABLE payment_transactions DROP CONSTRAINT IF EXISTS payment_transactions_status_check");

        // Re-add the original constraint (without 'pending')
        DB::statement("ALTER TABLE payment_transactions ADD CONSTRAINT payment_transactions_status_check CHECK (status IN ('success', 'failed'))");

        // Restore original default
        DB::statement("ALTER TABLE payment_transactions ALTER COLUMN status SET DEFAULT 'failed'");
    }
};