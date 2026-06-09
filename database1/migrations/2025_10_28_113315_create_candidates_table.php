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
        Schema::create('candidates', function (Blueprint $table) {
            $table->id();
            $table->string('code',100)->unique()->nullable();
            $table->uuid('uuid')->unique()->nullable();
            $table->foreignId('candidate_type_id')->constrained('candidate_types')->onDelete('cascade');
            $table->foreignId('panel_id')->constrained('panels')->onDelete('cascade');
            $table->string('photo_url',255)->nullable()->nullable();
            $table->string('name',255);
            $table->string('symbol',100)->nullable(); 
            $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('set null');
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('candidates');
    }
};
