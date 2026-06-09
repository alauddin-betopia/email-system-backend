<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\ElectionSetup;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('election_setups', function (Blueprint $table) {
            $table->id();
            $table->string('code', 100)->unique()->nullable();
            $table->string('uuid', 100)->unique()->nullable();
            $table->string('election_name', 255);
            $table->date('election_date');
            $table->time('from_time');
            $table->time('to_time');
            $table->string('location', 255)->nullable();
            $table->text('description')->nullable();
            $table->string('election_status', 50)->default(ElectionSetup::ELECTION_STATUS_PENDING); // ✅ default value
            $table->string('voting_count_status', 50)->default(ElectionSetup::VOTING_COUNT_STATUS_NOT_STARTED); // ✅ default value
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
        Schema::dropIfExists('election_setups');
    }
};
