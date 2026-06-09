<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use DB;
use Illuminate\Support\Str;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('users')->insert([
            'uuid' => (string) Str::uuid(),
            'name' => 'SuperAdmin',
            'email' => 'superAdmin@gmail.com',
            'phone' => '0123456789',
            'password' => '$2y$12$hq54ymc7ynsFUPOqqkAoKuiTJJixxOXKwZpc3e3hVJ0DcOglAZ5Hu', // encrypted password
            'gender' => 'Male',
            'profile_image_link' => null,
            'status' => 1,
            'email_verified_at' => null,
            'panel_id' => null,
            'token' => null,
            'ttl' => null,
            'remember_token' => null,
            'created_at' => '2024-10-07 10:59:24',
            'updated_at' => '2024-10-07 10:59:24',
        ]);

        DB::table('users')->insert([
            'uuid' => (string) Str::uuid(),
            'name' => 'Panel A',
            'email' => 'panelA@gmail.com',
            'phone' => '01234567891',
            'password' => '$2y$12$hq54ymc7ynsFUPOqqkAoKuiTJJixxOXKwZpc3e3hVJ0DcOglAZ5Hu', // encrypted password
            'gender' => 'Male',
            'profile_image_link' => null,
            'status' => 1,
            'email_verified_at' => null,
            'panel_id' => 1,
            'token' => null,
            'ttl' => null,
            'remember_token' => null,
            'created_at' => '2024-10-07 10:59:24',
            'updated_at' => '2024-10-07 10:59:24',
        ]);

        DB::table('users')->insert([
            'uuid' => (string) Str::uuid(),
            'name' => 'Panel B',
            'email' => 'panelB@gmail.com',
            'phone' => '01234567819',
            'password' => '$2y$12$hq54ymc7ynsFUPOqqkAoKuiTJJixxOXKwZpc3e3hVJ0DcOglAZ5Hu', // encrypted password
            'gender' => 'Male',
            'profile_image_link' => null,
            'status' => 1,
            'email_verified_at' => null,
            'panel_id' => 2,
            'token' => null,
            'ttl' => null,
            'remember_token' => null,
            'created_at' => '2024-10-07 10:59:24',
            'updated_at' => '2024-10-07 10:59:24',
        ]);

        DB::table('users')->insert([
            'uuid' => (string) Str::uuid(),
            'name' => 'ElectionCommissionUser',
            'email' => 'electioncommission@gmail.com',
            'phone' => '01234516789',
            'password' => '$2y$12$hq54ymc7ynsFUPOqqkAoKuiTJJixxOXKwZpc3e3hVJ0DcOglAZ5Hu', // encrypted password
            'gender' => 'Male',
            'profile_image_link' => null,
            'status' => 1,
            'email_verified_at' => null,
            'panel_id' => null,
            'token' => null,
            'ttl' => null,
            'remember_token' => null,
            'created_at' => '2024-10-07 10:59:24',
            'updated_at' => '2024-10-07 10:59:24',
        ]);


        DB::table('users')->insert([
            'uuid' => (string) Str::uuid(),
            'name' => 'PollOfficerUser',
            'email' => 'pollofficer@gmail.com',
            'phone' => '01123456789',
            'password' => '$2y$12$hq54ymc7ynsFUPOqqkAoKuiTJJixxOXKwZpc3e3hVJ0DcOglAZ5Hu', // encrypted password
            'gender' => 'Male',
            'profile_image_link' => null,
            'status' => 1,
            'email_verified_at' => null,
            'panel_id' => null,
            'token' => null,
            'ttl' => null,
            'remember_token' => null,
            'created_at' => '2024-10-07 10:59:24',
            'updated_at' => '2024-10-07 10:59:24',
        ]);
    }
}
