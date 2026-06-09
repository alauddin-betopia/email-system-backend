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
        Schema::create('delivered_mails', function (Blueprint $table) {
            $table->id();
            $table->string('code', 50)->unique()->nullable();
            $table->uuid('uuid')->unique()->nullable();
            $table->foreignId('contact_id')->nullable();
            $table->foreignId('email_id')->nullable();
            $table->foreignId('campaign_id')->nullable();
            $table->string('email');
            $table->unsignedBigInteger('created_by')->nullable();
            $table->tinyInteger('status')->default(1)->comment("1=unread , 2= pending, 3= read mail,4=clicked"); // 1=unread , 2= pending, 3= read mail 4= clicked
            $table->foreignId('company_id')->nullable()->constrained()->nullOnDelete();
            $table->foreign('created_by')->references('id')->on('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('delivered_mails');
    }
};
