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
        Schema::table('candidates', function (Blueprint $table) {
            // Drop the existing foreign key constraint first
            $table->dropForeign(['candidate_type_id']);

            // Re-add the constraint with RESTRICT on delete
            $table->foreign('candidate_type_id')
                ->references('id')
                ->on('candidate_types')
                ->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('candidates', function (Blueprint $table) {
            // Drop the restricted constraint
            $table->dropForeign(['candidate_type_id']);
            // Re-add the original constraint (assuming cascade was the old behavior)
            $table->foreign('candidate_type_id')
                ->references('id')
                ->on('candidate_types')
                ->onDelete('cascade');
        });
    }
};
