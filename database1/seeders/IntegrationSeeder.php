<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Integration;
use App\Helper\EncryptionHelper;

class IntegrationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        // SMTP Email Integration
        Integration::create(
            [
                'provider' => 'smtp',
                'label' => 'SMTP Email Integration',
                'credentials' => json_encode([
                    'host' => 'smtp-relay.brevo.com',
                    'port' => 587,
                    'username' => '995f55001@smtp-brevo.com', // Brevo SMTP username
                    'password' => 'SGOawh5dpTbV412c', // Brevo SMTP password
                    'encryption' => 'tls',
                    'from_address' => 'info@zhbsolutions.com',
                    'from_name' => 'ZHB Solutions',
                ]),
                'is_active' => true,
                'is_default' => true,
                'mode' => 'live',
                'user_id' => 1
            ],
        );
        
    }
}
