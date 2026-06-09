<?php

namespace Database\Seeders;

use Illuminate\Support\Str;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class DesignationsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $designations = [
            ['name' => 'Manager', 'description' => 'Team Manager'],
            ['name' => 'Assistant Manager', 'description' => 'Assists the Manager'],
            ['name' => 'Executive', 'description' => 'Operational Executive'],
            ['name' => 'Senior Executive', 'description' => 'Handles senior operations'],
            ['name' => 'Intern', 'description' => 'Intern / Trainee'],
        ];
        $companyIds = DB::table('companies')->pluck('id')->toArray();

        foreach ($designations as $key => $des) {
            DB::table('designations')->insert([
                'code' => 'DES-' . ($key + rand(999, 9999)),
                'uuid' => Str::uuid(),
                'name' => $des['name'],
                'company_id' => 1,
                'department_id' => 1,
                'description' => $des['description'],
                'created_at' => now(),
                'updated_at' => now()
            ]);
        }
    }
}
