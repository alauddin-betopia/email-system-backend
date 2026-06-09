<?php

namespace Database\Seeders;

use App\Models\Company;
use Illuminate\Support\Str;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class BranchesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $branches = [
            ['name' => 'Head Office', 'address' => 'Dhaka'],
            ['name' => 'Mirpur Branch', 'address' => 'Dhaka'],
            ['name' => 'Uttara Branch', 'address' => 'Dhaka'],
            ['name' => 'Gulshan Branch', 'address' => 'Dhaka'],
            ['name' => 'Banani Branch', 'address' => 'Dhaka'],
        ];

        // Get all company IDs
        // $companyIds = Company::pluck('id')->toArray();

        foreach ($branches as $key => $branch) {
            DB::table('branches')->insert([
                'code'       => 'BRN-' . rand(1000, 9999),
                'company_id' => 1,
                'uuid'       => Str::uuid(),
                'name'       => $branch['name'],
                'address'    => $branch['address'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
