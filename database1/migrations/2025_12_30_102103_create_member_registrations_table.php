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
        Schema::create('member_registrations', function (Blueprint $table) {
            $table->id();
            
            // Unique fields implicitly indexed
            $table->string('code')->unique()->nullable();
            $table->string('uuid')->unique()->nullable();

            // Personal Information
            $table->string('first_name')->index(); // Indexed for search/filtering
            $table->string('middle_name')->nullable()->index(); // Optional middle name
            $table->string('last_name')->index();  // Indexed for search/filtering
            $table->text('metadata_card')->nullable();

            $table->date('date_of_birth')->index()->nullable(); // Indexed for age-related queries
            $table->boolean('is_18_or_above')->default(false)->index()->nullable(); // Indexed for filtering on age status
            $table->string('gender', 20)->nullable()->index(); // Indexed for filtering by gender

            // Contact Information
            $table->string('email', 255)->nullable(); // Unique implies index
            $table->string('phone', 20)->index(); // Indexed for phone number lookups
            $table->text('address')->nullable();
            
            $table->string('identification_number', 50)->nullable()->index(); // Indexed for national ID lookups
            // Photo Upload
            $table->text('photo_url')->nullable();
            $table->string('photo_filename')->nullable();
            $table->timestamp('photo_uploaded_at')->nullable();
            
            
            $table->string('voter_id_generated', 50)->nullable()->index(); // Indexed for national ID lookups
            $table->string('national_id', 50)->nullable()->index(); // Indexed for national ID lookups


            // Panel Selection
            // Foreign key with nullable column
            $table->unsignedBigInteger('panel_id')->nullable();
            $table->foreign('panel_id')->references('id')->on('panels')->onDelete('restrict');

            // Membership Type
            // Foreign keys automatically create an index
            $table->unsignedBigInteger('membership_type_id');
            $table->foreign('membership_type_id')->references('id')->on('membership_types')->onDelete('restrict');

            // Acknowledged and Registration Status
            $table->boolean('acknowledged_status')->default(false)->index()->nullable(); // Indexed for filtering paid/unpaid registrations
            $table->enum('status', ['registered', 'disputed', 'rejected'])->default('registered')->index();
            // $table->enum('status', ['pending', 'approved', 'rejected', 'disputed'])->default('pending')->index();

            // Drivers License Information
            $table->string('drivers_license_number', 50)->nullable()->index(); // Indexed for driver's license lookups
            $table->date('drivers_license_expiry')->nullable();

            // Approval/Dispute Information
            // $table->string('reviewed_by', 100)->nullable()->index(); // Indexed for filtering by reviewer
            // $table->timestamp('reviewed_at')->nullable();

            $table->timestamp('approved_at')->nullable()->index(); // Indexed for filtering approved registrations
            $table->text('dispute_reason')->nullable();

            // Voted Status
            $table->timestamp('voted_at')->nullable()->index(); // Indexed for filtering by vote date

            // // Payment Status
            // $table->boolean('payment_received')->default(false)->index()->nullable(); // Indexed for filtering paid/unpaid registrations
            // $table->date('payment_date')->nullable();
            // $table->string('payment_receipt_number', 50)->nullable();

            // Created By (User who created the registration)
            $table->unsignedBigInteger('created_by')->nullable()->index();
            $table->foreign('created_by')->references('id')->on('users')->onDelete('restrict');
            $table->foreignId('batch_import_detail_id')->nullable()->constrained('batch_import_details')->onDelete('set null');

            // Timestamps
            $table->timestamp('registered_at')->useCurrent()->index()->nullable(); // Indexed for filtering and ordering by registration date
            
            // Laravel's default timestamps, good practice to index them for ordering/filtering
            $table->timestamps(); // This creates 'created_at' and 'updated_at'
            $table->softDeletes();

            $table->index(['created_at', 'updated_at']); // Combined index for typical timestamp queries
            
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('member_registrations');
    }
};
