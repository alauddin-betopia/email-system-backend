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
        Schema::table('election_setups', function (Blueprint $table) {
            $table->string('election_name', 255)->nullable()->change();
            $table->date('election_date')->nullable()->change();
            $table->time('from_time')->nullable()->change();
            $table->time('to_time')->nullable()->change();
            $table->string('location', 255)->nullable()->change();
            $table->text('description')->nullable()->change();
            $table->string('election_status', 50)->nullable()->default(null)->change();
            $table->string('voting_count_status', 50)->nullable()->default(null)->change();
            $table->foreignId('created_by')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('election_setups', function (Blueprint $table) {
            $table->string('election_name', 255)->nullable(false)->change();
            $table->date('election_date')->nullable(false)->change();
            $table->time('from_time')->nullable(false)->change();
            $table->time('to_time')->nullable(false)->change();
            $table->string('location', 255)->nullable()->change();
            $table->text('description')->nullable()->change();
            $table->string('election_status', 50)->default('pending')->nullable(false)->change();
            $table->string('voting_count_status', 50)->default('not_started')->nullable(false)->change();
            $table->foreignId('created_by')->nullable()->change();
        });
    }
};
