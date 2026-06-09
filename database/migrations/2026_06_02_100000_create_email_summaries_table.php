<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('email_summaries', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('email_id')->nullable()->index();
            $table->text('summary');
            $table->text('original_body');
            $table->unsignedBigInteger('created_by')->nullable()->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('email_summaries');
    }
};
