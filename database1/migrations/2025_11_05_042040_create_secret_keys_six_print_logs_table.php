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
        Schema::create('secret_keys_six_print_logs', function (Blueprint $table) {
            $table->id();
            $table->string('uuid', 100)->nullable();
            $table->foreignId('print_attempt_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();
            $table->foreignId('mail_attempt_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();
            $table->text('device_info')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('secret_keys_six_print_logs');
    }
};
