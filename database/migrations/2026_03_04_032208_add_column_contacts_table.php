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
        Schema::table('contacts', function (Blueprint $table) {
            $table->unsignedBigInteger('batch_import_detail_id')->nullable()->after('id');
            $table->foreign('batch_import_detail_id')
                ->references('id')
                ->on('batch_import_details')
                ->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('contacts', function (Blueprint $table) {
            $table->dropForeign(['batch_import_detail_id']);
            $table->dropColumn('batch_import_detail_id');
        });
    }
    
};
