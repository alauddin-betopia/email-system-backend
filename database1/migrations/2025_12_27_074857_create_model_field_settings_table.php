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
        Schema::create('model_field_settings', function (Blueprint $table) {
            $table->id();
            $table->string('model_name');   // e.g., App\Models\Order
            $table->string('field_name');   // e.g., note, amount
            $table->boolean('required')->default(true);   // 1 = required, 0 = optional
            $table->integer('min_length')->nullable();
            $table->integer('max_length')->nullable();
            $table->string('regex')->nullable();
            $table->string('unique_table')->nullable();
            $table->string('unique_column')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('model_field_settings');
    }
};
