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
        Schema::table('users', function (Blueprint $table) {
            $table->string('token', 255)->nullable();
            $table->string('gender', 100)->nullable();
            $table->tinyInteger('status')->default(0); //0-inactive, 1-active
            $table->string('uuid', 100)->unique()->nullable();
            $table->boolean('mfa_status')->default(false)->after('password');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('token', 255)->nullable();
            $table->string('gender', 100)->unique()->nullable();
            $table->string('gender', 100)->nullable();
            $table->tinyInteger('status')->default(0); //0-inactive, 1-active
            $table->string('uuid', 100)->unique()->nullable();
        });
    }
};
