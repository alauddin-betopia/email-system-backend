<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   public function up(): void
    {
        Schema::create('organizations', function (Blueprint $table) {
            $table->id();

            // Core Identity
            $table->string('name');
            $table->string('tagline')->nullable();

            // Branding
            $table->string('logo')->nullable();      // navbar / light bg
            $table->string('favicon')->nullable();
            $table->string('login_page_image')->nullable();

            // Contact Info
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->string('website')->nullable();

            // Address / Legal
            $table->text('address')->nullable();

            // Ownership
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();

            // Metadata (future-proof)
            $table->jsonb('settings')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('organizations');
    }
};
