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
        Schema::create('metadatas', function (Blueprint $table) {
            $table->id();

            $table->string('uuid')->unique()->nullable();
            $table->string('code', 100)->unique()->nullable();

            $table->string('model', 150); // App\Models\User
            $table->unsignedBigInteger('model_id')->nullable(); // NULL = model-level

            $table->string('field_name', 150);
            $table->text('field_value')->nullable();

            $table->enum('scope', ['model', 'record']);
            $table->string('applies_to', 150);
            $table->enum('override_behavior', ['inherit', 'override', 'merge'])->default('override');

            $table->text('valid_use_case')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->unique(['model', 'model_id', 'field_name']);
            $table->index(['model']);
            $table->index(['model_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('metadatas');
    }
};
