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
        Schema::create('campaign_groups', function (Blueprint $table) {
            $table->id();

            // Foreign keys
            $table->foreignId('campaign_id')
                ->constrained('campaigns')    // references 'id' on 'campaigns' table
                ->onDelete('cascade');        // optional: deletes related rows if campaign deleted

            $table->foreignId('contact_group_id')
                ->constrained('contact_groups')  // references 'id' on 'contact_groups' table
                ->onDelete('cascade');           // optional

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('campaign_groups');
    }
};
