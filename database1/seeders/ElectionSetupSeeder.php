<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use DB;

class ElectionSetupSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('election_setups')->insert([
            'code' => 'ELECT-202511-0001',
            'uuid' => (string) Str::uuid(),
            'election_name' => '2025 Member Election',
            'election_date' => '2025-11-15',
            'from_time' => '09:00:00',
            'to_time' => '18:00:00',
            'location' => 'Dhaka HQ',
            'description' => 'Election for 2025 BAG Members.',
            'election_status' => 'pending',
            'voting_count_status' => 'not_started',
            'import_close_date_time' => '2025-11-13 18:00:00',
            'panel_admin_registration_close_date_time' => '2025-11-14 09:00:00',
            'individual_payment_close_date_time' => '2025-11-14 23:59:00',
            'ec_superadmin_input_access_close_date_time' => '2025-11-20 23:59:00',
            'created_by' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
