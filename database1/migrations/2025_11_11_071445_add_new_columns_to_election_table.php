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

            // Life member insertion deadline
            $table->timestamp('import_close_date_time')->nullable();

            // Panel admin registration close time
            $table->timestamp('panel_admin_registration_close_date_time')->nullable();

            // Individual payment close time
            $table->timestamp('individual_payment_close_date_time')->nullable();

            // EC and Super Admin input access close time
            $table->timestamp('ec_superadmin_input_access_close_date_time')->nullable();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('election_setups', function (Blueprint $table) {
            $table->dropColumn([
                'import_close_date_time',
                'panel_admin_registration_close_date_time',
                'individual_payment_close_date_time',
                'ec_superadmin_input_access_close_date_time',
            ]);
        });
    }
    
};
