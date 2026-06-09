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
        Schema::create('contact_group_contacts', function (Blueprint $table) {
            $table->id();
            $table->string('code', 50)->unique()->nullable();
            $table->uuid('uuid')->unique()->nullable();
            $table->unsignedBigInteger('contact_group_id');
            $table->unsignedBigInteger('contact_id');

            $table->timestamps();

            $table->unique(['contact_group_id', 'contact_id']);

            $table->foreign('contact_group_id')->references('id')->on('contact_groups')->cascadeOnDelete();
            $table->foreign('contact_id')->references('id')->on('contacts')->cascadeOnDelete();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contact_group_contacts');
    }
};
