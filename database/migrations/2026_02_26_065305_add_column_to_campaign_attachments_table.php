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
        Schema::table('campaign_attachments', function (Blueprint $table) {
            $table->string('original_name')->nullable();      // User friendly name
            $table->string('file_path')->nullable();          // Path in storage
            $table->string('file_ext', 10)->nullable();       // pdf, png, etc
            $table->unsignedBigInteger('file_size')->nullable();    // In bytes
            $table->string('mime_type')->nullable();
            // $table->unsignedBigInteger('created_by')->nullable();
            // $table->unsignedBigInteger('updated_by')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('campaign_attachments', function (Blueprint $table) {
            $table->dropColumn([
                'original_name',
                'file_path',
                'file_ext',
                'file_size',
                'mime_type',
                // 'created_by',
                // 'updated_by',
            ]);
        });
    }
};
