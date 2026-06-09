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
        Schema::create('settings_application', function (Blueprint $table) {
            $table->id();
            $table->string('code', 100)->unique()->nullable();
            $table->string('uuid', 100)->unique()->nullable();
            $table->string('app_name');
            $table->string('app_title')->nullable();
            $table->string('app_email')->nullable();
            $table->string('app_phone')->nullable();
            $table->string('app_address')->nullable();
            $table->text('app_description')->nullable();
            $table->string('app_logo')->nullable();
            $table->string('app_favicon')->nullable();
            $table->foreignId('company_id')->nullable();

            // $table->boolean('email_campaign_default_header_status')->default(true);
            // $table->boolean('email_campaign_default_footer_status')->default(true);

            // $table->boolean('email_default_header_status')->default(true);
            // $table->boolean('email_default_footer_status')->default(true);

            // // Mail configuration
            // $table->string('mail_host')->nullable();
            // $table->integer('mail_port')->nullable();
            // $table->string('mail_username')->nullable();
            // $table->string('mail_password')->nullable();
            // $table->string('mail_encryption')->nullable();
            // $table->string('mail_from_address')->nullable();
            // $table->string('mail_from_name')->nullable();
            // $table->foreignId('company_id')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('settings_application');
    }
};
