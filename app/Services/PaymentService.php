<?php

namespace App\Services;

use App\Models\MemberPaymentTransaction;
use App\Models\PaymentTransaction;
use App\PaymentGateways\StripeGateway;
// use App\PaymentGateways\PaypalGateway;
// use App\PaymentGateways\BkashGateway;
// use App\PaymentGateways\NagadGateway;

class PaymentService
{
    public function initiate(string $gateway, array $data): array
    {
        $gatewayInstance = match ($gateway) {
            'stripe' => app(StripeGateway::class),
            // 'paypal' => app(PaypalGateway::class),
            // 'bkash'  => app(BkashGateway::class),
            // 'nagad'  => app(NagadGateway::class),
            default  => throw new \InvalidArgumentException('Unsupported payment gateway'),
        };

        $response = $gatewayInstance->createPayment($data);

        // Ensure we have a member_registration_id (DB column is NOT NULL)
        $memberRegistrationId = $data['metadata']['member_registration_id'] ?? null;
        if (empty($memberRegistrationId)) {
            throw new \InvalidArgumentException('member_registration_id is required in metadata when initiating a payment');
        }

        // MemberPaymentTransaction::create([
        //     'member_registration_id' => $memberRegistrationId,
        //     'reference' => $response['reference'],
        //     'gateway' => $gateway,
        //     'amount' => $data['amount'],
        //     'status' => 'pending',
        //     'provider_response' => $response['raw'] ?? null,
        // ]);

        return $response;
    }
}
