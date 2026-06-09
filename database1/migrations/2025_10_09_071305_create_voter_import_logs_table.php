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
        Schema::create('voter_import_logs', function (Blueprint $table) {
            $table->id();
            $table->string('file_name');
            $table->integer('total_rows')->default(0);
            $table->integer('success_count')->default(0);
            $table->integer('failure_count')->default(0);
            $table->json('errors')->nullable();
            $table->enum('status', ['registered', 'disputed', 'rejected'])->default('registered');

                        // $status = $faker->randomElement(['registered', 'disputed', 'rejected']);

            // $table->enum('status', ['pending', 'processing', 'completed', 'failed'])->default('pending');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('voter_import_logs');
    }
};
