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

            // $table->unsignedBigInteger('batch_import_id')->nullable();
            $table->foreignId('batch_import_id')->nullable()
                ->constrained('batch_imports')
                ->onDelete('restrict');

            // Match your contacts table structure
            $table->string('uuid')->nullable();
            $table->string('code')->nullable();
            $table->string('name')->nullable();
            $table->string('photo')->nullable();
            $table->string('phone_number')->nullable();
            $table->string('email')->nullable();
            $table->text('address')->nullable();
            $table->date('date_of_birth')->nullable();
            $table->date('date_of_joining')->nullable();
            $table->string('employee_code')->nullable();
            
            // Foreign keys
            $table->unsignedBigInteger('department_id')->nullable();
            $table->unsignedBigInteger('designation_id')->nullable();
            $table->unsignedBigInteger('company_id')->nullable();
            $table->unsignedBigInteger('branch_id')->nullable();
            
            // Status fields
            $table->string('status')->nullable(); // active/inactive etc.
            $table->string('upload_status')->nullable(); // pending/success/failed
            $table->string('duplicate_status')->nullable(); // true/false
            $table->text('validation_errors')->nullable(); // JSON for validation errors
            
            // Add duplicate tracking fields
            $table->unsignedBigInteger('duplicate_of_contact_id')->nullable(); // Reference to existing contact if duplicate
            $table->string('duplicate_reason')->nullable(); // Why it was marked as duplicate
            
            // Keep raw copy of row (good for future auditing)
            $table->text('raw_data')->nullable();
            
            // Audit fields
            $table->string('created_by')->nullable();
            $table->string('updated_by')->nullable();
            
            $table->softDeletes();
            $table->timestamps();
            
            // Add indexes for better performance
            $table->index('batch_import_id');
            $table->index('email');
            $table->index('phone_number');
            $table->index('company_id');
            $table->index('duplicate_status');
            $table->index('upload_status');
            $table->index('status');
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
