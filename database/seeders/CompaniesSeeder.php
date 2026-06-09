<?php

namespace Database\Seeders;

use Illuminate\Support\Str;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class CompaniesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $companies = [
            [
                'company_name' => 'Betopia Group',
                'company_address' => 'Dhaka, Bangladesh',
                'company_website' => 'https://betopialimited.com/',
                'company_email' => 'info@techsoft.com',
                'company_phone' => '01800000000',
            ],
            [
                'company_name' => 'Softvence',
                'company_address' => 'Dhaka, Bangladesh',
                'company_website' => 'https://softvence.agency/',
                'company_email' => 'support@globalit.com',
                'company_phone' => '01700000000',
            ],
            [
                'company_name' => 'BdCalling',
                'company_address' => 'Dhaka, Bangladesh',
                'company_website' => 'https://bdcalling.com/',
                'company_email' => 'support@globalit.com',
                'company_phone' => '01700000000',
            ],
        ];

        foreach ($companies as $key => $company) {
            DB::table('companies')->insert([
                'code' => 'COMP-' . ($key + rand(999, 9999)),
                'uuid' => Str::uuid(),
                'company_name' => $company['company_name'],
                'company_address' => $company['company_address'],
                'company_logo' => null,
                'company_website' => $company['company_website'],
                'company_email' => $company['company_email'],
                'company_phone' => $company['company_phone'],
                'created_at' => now(),
                'updated_at' => now()
            ]);
        }

    }
}
