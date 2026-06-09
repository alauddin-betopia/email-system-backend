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
        Schema::create('membership_types', function (Blueprint $table) {
            $table->id(); // Auto-incrementing primary key
            $table->string('code')->unique()->nullable(); // Changed from
            $table->string('uuid')->unique()->nullable();
            $table->string('name', 50); // e.g., 'Standard', 'Life Member'
            $table->decimal('fee', 10, 2); // e.g., 20.00, 300.00
            $table->text('description')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->foreign('created_by')->references('id')->on('users')->onDelete('set null');
            $table->foreign('updated_by')->references('id')->on('users')->onDelete('set null');
            $table->timestamps();
            $table->softDeletes(); // For soft deletion
        });

        // // Seed some initial membership types
        // \DB::table('membership_types')->insert([
        //     [
        //         'name' => 'Standard',
        //         'fee' => 20.00,
        //         'description' => 'Standard annual membership.',
        //         'created_at' => now(),
        //         'updated_at' => now(),
        //     ],
        //     [
        //         'name' => 'Life Memberbership',
        //         'fee' => 300.00,
        //         'description' => 'One-time payment for lifetime membership.',
        //         'created_at' => now(),
        //         'updated_at' => now(),
        //     ],
        // ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('membership_types');
    }
};
