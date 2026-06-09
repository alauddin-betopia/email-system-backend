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
        Schema::create('settings', function (Blueprint $table) {
            $table->id(); // bigint, auto-increment
            $table->string('code', 20)->nullable();
            $table->string('uuid')->nullable();
            $table->string('key', 150)->comment('Dot notation supported e.g. system.maintenance.enabled');
            
            // PostgreSQL JSONB
            $table->jsonb('value')->comment('Flexible value storage');
            $table->string('data_type', 30)->default('string')->comment('string | boolean | integer | float | json | array | encrypted');
            
            $table->text('description')->nullable();
            
            $table->string('scope', 50)->comment('global | tenant | table | user | module | page | environment');

            $table->unsignedBigInteger('scope_id')->nullable()->comment('NULL for global, otherwise table_id / tenant_id / user_id / page_id');


            // $table->boolean('is_encrypted')->default(false);
            // $table->boolean('is_public')->default(false);


            $table->timestamps();

            // Indexes
            $table->unique(
                ['scope', 'scope_id', 'key'],
                'uniq_settings_scope_key'
            );

            $table->index('key', 'idx_settings_key');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
