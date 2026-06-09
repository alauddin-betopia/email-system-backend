<?php

namespace Database\Seeders;

// use App\Models\Settings;
use App\Models\SettingSmtp;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class SettingSmtpSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        
        if (Schema::hasTable('settings_smtp')) {
            SettingSmtp::create(
                [
                    'mail_mailer'     => 'smtp',
                    'mail_host'       => 'email-smtp.us-east-1.amazonaws.com',
                    'mail_port'       => 587,
                    'mail_username'   => 'AKIAZ5TC5IDCO4JFKAMT',
                    'mail_password'   => 'BIYeI1UaGEFgVzsKtCeKXpNhzlwo4rvdGgZZjCYlZV5K',
                    'mail_encryption' => 'tls',
                    'mail_from_address' => 'muhammad@betopiagroup.com',
                    'mail_from_name' => 'Muhammad Monir Hossain',
                    'company_id'     => null,
                    'updated_at'     => now(),
                    'created_at'     => now(),
                ]
            );

            SettingSmtp::create(
                [
                    'mail_mailer'     => 'smtp',
                    'mail_host'       => 'email-smtp.us-east-1.amazonaws.com',
                    'mail_port'       => 587,
                    'mail_username'   => 'AKIAZ5TC5IDCO4JFKAMT',
                    'mail_password'   => 'BIYeI1UaGEFgVzsKtCeKXpNhzlwo4rvdGgZZjCYlZV5K',
                    'mail_encryption' => 'tls',
                    'mail_from_address' => 'corporateaffairs@betopiagroup.com',
                    'mail_from_name' => 'Corporate Affairs',
                    'company_id'     => null,
                    'updated_at'     => now(),
                    'created_at'     => now(),
                ]
            );

            SettingSmtp::create(
                [
                    'mail_mailer'     => 'smtp',
                    'mail_host'       => 'email-smtp.us-east-1.amazonaws.com',
                    'mail_port'       => 587,
                    'mail_username'   => 'AKIAZ5TC5IDCO4JFKAMT',
                    'mail_password'   => 'BIYeI1UaGEFgVzsKtCeKXpNhzlwo4rvdGgZZjCYlZV5K',
                    'mail_encryption' => 'tls',
                    'mail_from_address' => 'sajedul.islam@betopiagroup.com',
                    'mail_from_name' => 'Sajedul Islam',
                    'company_id'     => null,
                    'updated_at'     => now(),
                    'created_at'     => now(),
                ]

            );
        }
    }
}
