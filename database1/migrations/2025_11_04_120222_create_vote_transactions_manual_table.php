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
        Schema::create('vote_transactions_manual', function (Blueprint $table) {
            // VoteTransaction
            $table->id();
            $table->string('election_id');
            $table->string('voter_id')->nullable(); //uuid
            $table->string('candidate_id'); //uuid
            $table->string('device_id'); //uuid
            $table->string('attempted_by'); //uuid
            $table->unsignedInteger('vote_count');
            $table->dateTime('cast_time')->useCurrent();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vote_transactions');
    }
};
