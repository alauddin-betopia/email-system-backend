<?php

namespace Database\Seeders;

// use App\Models\Settings;

use App\Models\SettingApplication;
use App\Models\SettingSmtp;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class SettingApplicationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        if (Schema::hasTable('settings_application')) {
            SettingApplication::updateOrInsert(
                ['id' => 1], // Ensure only one settings row
                [
                    'app_name'        => 'Betopia',
                    'app_title'       => 'Betopia Email Campaign',
                    'app_email'       => 'info@example.com',
                    'app_phone'       => '+8801000000000',
                    'app_address'     => 'Dhaka, Bangladesh',
                    'app_description' => 'This is a default application description.',
                    'app_logo'        => asset('uploads/betopia.png'),
                    'app_favicon'     => asset('uploads/logo.webp'),
                    // 'mail_mailer'     => 'smtp',
                    // 'mail_host'       => 'email-smtp.us-east-1.amazonaws.com',
                    // 'mail_port'       => 587,
                    // 'mail_username'   => 'AKIAZ5TC5IDCO4JFKAMT',
                    // 'mail_password'   => 'BIYeI1UaGEFgVzsKtCeKXpNhzlwo4rvdGgZZjCYlZV5K',
                    // 'mail_encryption' => 'tls',
                    // 'mail_from_address' => 'muhammad@betopiagroup.com',
                    // 'mail_from_name' => 'Muhammad Monir Hossain',
                    // 'company_id'     => null,
                    // 'updated_at'     => now(),
                    // 'created_at'     => now(),
                ]
            );
        }
    }
}
