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
        Schema::create('form_validation_settings', function (Blueprint $table) {
            $table->id();
            $table->string('model_name');     // e.g., App\Models\User
            $table->string('field_name');     // e.g., name, email
            $table->jsonb('attributes');       // e.g., {"required":1,"min":3,"max":255,"regex":null,"unique":null}
            $table->timestamps();

            // Ensure unique model_name + field_name combination
            $table->unique(['model_name', 'field_name'], 'unique_model_field');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('form_validation_settings');
    }
};
