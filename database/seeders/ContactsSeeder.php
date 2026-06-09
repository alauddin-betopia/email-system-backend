<?php

namespace Database\Seeders;

use Illuminate\Support\Str;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Faker\Factory as Faker;

class ContactsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create();

        $departmentIds = DB::table('departments')->pluck('id')->toArray();
        $designationIds = DB::table('designations')->pluck('id')->toArray();
        $companyIds = DB::table('companies')->pluck('id')->toArray();
        $branchIds = DB::table('branches')->pluck('id')->toArray();

        for ($i = 0; $i < 1; $i++) {
            DB::table('contacts')->insert([
                'code' => 'CON-' . rand(1000, 9999),
                'uuid' => Str::uuid(),
                'name' => $faker->name,
                'photo'=>null,
                'phone_number' => $faker->phoneNumber,
                'email' => 'juned.betopialimited@gmail.com',
                'address' => $faker->address,
                'date_of_birth' => $faker->date(),
                'date_of_joining' => $faker->date(),
                'employee_code' => 'EMP-' . $i,
                'department_id' => $faker->randomElement($departmentIds),
                'designation_id' => $faker->randomElement($designationIds),
                'company_id' => 1,
                'branch_id' => $faker->randomElement($branchIds),
                'created_at' => now(),
                'updated_at' => now()
            ]);
        }
    }
}
