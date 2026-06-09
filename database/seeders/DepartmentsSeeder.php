<?php

namespace Database\Seeders;

use Illuminate\Support\Str;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class DepartmentsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $departments = [
            ['name' => 'Human Resources', 'description' => 'Handles employee management'],
            ['name' => 'Finance', 'description' => 'Handles company finances'],
            ['name' => 'IT Department', 'description' => 'Handles IT and Infrastructure'],
            ['name' => 'Marketing', 'description' => 'Promotions and advertising'],
            ['name' => 'Sales', 'description' => 'Sales operations'],
        ];

        $companyIds = DB::table('companies')->pluck('id')->toArray();

        foreach ($departments as $key => $dept) {
            DB::table('departments')->insert([
                'code' => 'DEPT-' . ($key + rand(999, 9999)),
                'uuid' => Str::uuid(),
                'name' => $dept['name'],
                'company_id' => 1,
                'branch_id' => 1,
                'description' => $dept['description'],
                'created_at' => now(),
                'updated_at' => now()
            ]);
        }
    }
}
