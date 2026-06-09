<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use DB;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = [
            ['name' => 'Super Admin', 'guard_name' => 'api'],
            ['name' => 'Company Admin', 'guard_name' => 'api'],
            ['name' => 'General User', 'guard_name' => 'api'],
        ];

        DB::table('roles')->insert($roles);
    }
}
