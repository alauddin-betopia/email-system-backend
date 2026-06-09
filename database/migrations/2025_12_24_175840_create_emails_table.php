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
        Schema::create('emails', function (Blueprint $table) {
            $table->id();

            $table->string('code', 50)->unique()->nullable();
            $table->uuid('uuid')->unique()->nullable();

            $table->string('subject');

            // Final rendered body (snapshot)
            $table->longText('body')->nullable();

            // Optional template
            $table->foreignId('template_id')
                ->nullable()
                ->constrained('email_templates')
                ->nullOnDelete();

            // CC & BCC
            $table->json('cc_emails')->nullable();
            $table->json('bcc_emails')->nullable();

            // Sender info
            $table->string('from_email')->nullable();
            $table->string('reply_to')->nullable();

            // Audit
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->foreignId('company_id')->nullable()->constrained()->nullOnDelete();

            $table->foreign('created_by')->references('id')->on('users')->nullOnDelete();
            $table->foreign('updated_by')->references('id')->on('users')->nullOnDelete();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('emails');
    }
};
