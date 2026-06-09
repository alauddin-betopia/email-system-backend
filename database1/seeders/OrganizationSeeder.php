<?php

namespace Database\Seeders;


use App\Models\Organization;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class OrganizationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Organization::updateOrCreate(
            [
                'user_id' => 1, // owner user
                'name' => 'ZHB Solutions',
                'tagline' => 'Smart Digital Solutions',

                // Branding
                'logo' => 'uploads/branding/logo.png',
                'favicon' => 'uploads/branding/favicon.ico',
                'login_page_image' => 'uploads/branding/login-bg.jpg',

                // Contact Info
                'email' => 'info@zhbsolutions.com',
                'phone' => '+880-XXXXXXXXXX',
                'website' => 'https://zhbsolutions.com',

                // Address
                'address' => 'Dhaka, Bangladesh'

                
            ]
        );
    }
}
