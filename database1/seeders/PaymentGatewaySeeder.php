<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PaymentGateway;
use App\Helper\EncryptionHelper;
class PaymentGatewaySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Stripe
        PaymentGateway::updateOrCreate(
            ['gateway_name' => 'stripe'], // Unique identifier
            [
                'label' => 'Main Stripe Account',
                'credentials' => json_encode([ 
                    'api_key' => EncryptionHelper::encrypt('pk_test_51SHBTrRpaxVCumDmqIrwCVomnhaxFp0nmBwMGDemtJ5fwZvXi1oqIIUTZcbNsxU0C0k6jaSy14sHHgHfz5LHwhFJ00RANmiROF'),
                    'secret_key' => EncryptionHelper::encrypt('sk_test_51SHBTrRpaxVCumDmWHjtZspw4f2CDHnC6KjsXRgkSgxCv19UfCCi5XJVTxphH1MoMxoENhVQcgtM8ZOXEBlFoa7p00Ir6xLFUf'),
                    'webhook_secret' => EncryptionHelper::encrypt('whsec_79b9f5a597390e9c29d779c71fcda08aa12443a67e1d9c900f3eb2e347197887'),
                ]),
                'is_active' => true,
                'is_default' => true,
                'mode' => 'live',
            ]
        );

        // PayPal
        PaymentGateway::updateOrCreate(
            ['gateway_name' => 'paypal'],
            [
                'label' => 'Main PayPal Account',
                'credentials' => json_encode([
                    'client_id' => 'paypal_client_id',
                    'secret' => 'paypal_secret',
                ]),
                'is_active' => true,
                'is_default' => false,
                'mode' => 'live',
            ]
        );

        // bKash
        PaymentGateway::updateOrCreate(
            ['gateway_name' => 'bkash'],
            [
                'label' => 'bKash Account',
                'credentials' => json_encode([
                    'username' => 'bkash_username',
                    'password' => 'bkash_password',
                ]),
                'is_active' => true,
                'is_default' => false,
                'mode' => 'live',
            ]
        );

        // Nagad
        PaymentGateway::updateOrCreate(
            ['gateway_name' => 'nagad'],
            [
                'label' => 'Nagad Account',
                'credentials' => json_encode([
                    'username' => 'nagad_username',
                    'password' => 'nagad_password',
                ]),
                'is_active' => true,
                'is_default' => false,
                'mode' => 'live',
            ]
        );
    }
}
