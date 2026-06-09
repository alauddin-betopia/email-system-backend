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
        Schema::create('batch_import_details', function (Blueprint $table) {
        $table->id();

        $table->foreignId('batch_import_id')
            ->constrained('batch_imports')
            ->onDelete('restrict');

        // Imported voter fields
        $table->string('first_name')->nullable();
        $table->string('middle_name')->nullable();
        $table->string('last_name')->nullable();
        $table->string('email')->nullable();
        $table->string('phone')->nullable();
        $table->string('gender')->nullable();
        $table->string('address')->nullable();
        $table->string('national_id')->nullable();

        $table->date('drivers_license_expiry')->nullable();
        $table->date('date_of_birth')->nullable();
        $table->boolean('is_18_or_above')->nullable();

        $table->string('membership_type_name')->nullable();
        $table->string('upload_status')->nullable(); // True / False
        $table->string('duplicate_status')->nullable(); // True / False
        $table->string('validation_errors')->nullable(); // JSON for all the Column_names as Keys and Errors as Values or JSON array of objects with Keys as Column_names and Errors as Values

        // Keep raw copy of row (good for future auditing)
        $table->text('raw_data')->nullable();
        $table->string('created_by')->nullable();
        $table->string('updated_by')->nullable();
        $table->softDeletes();
        $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('batch_import_details');
    }
};
