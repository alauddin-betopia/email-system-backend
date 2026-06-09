<?php

namespace App\PaymentGateways;

use Stripe\StripeClient;
use App\Events\PaymentSucceeded;
use App\Models\MemberPaymentTransaction;
use App\Models\MemberRegistration;
use App\Models\PaymentGateway;
use Stripe\Webhook;
use App\Helper\EncryptionHelper;

class StripeGateway
{
    protected StripeClient $stripe;
    protected ?string $stripe_secret;
    protected ?string $stripe_webhook_secret;
    private const STRIPE_EVENT_STATUS_MAP = [

        // ===== SUCCESS =====
        'payment_intent.succeeded'        => 'payment_intent.succeeded',
        'charge.succeeded'                => 'charge.succeeded',
        'checkout.session.completed'      => 'checkout.session.completed',

        // ===== FAILURE =====
        'payment_intent.payment_failed'   => 'payment_intent.payment_failed',
        'charge.failed'                   => 'charge.failed',

        // ===== CANCELED / EXPIRED =====
        'payment_intent.canceled'         => 'payment_intent.canceled',
        'checkout.session.expired'        => 'checkout.session.expired',

        // ===== REFUND =====
        'charge.refunded'                 => 'charge.refunded',
        'refund.created'                  => 'refund.created',

        // ===== DISPUTE / CHARGEBACK =====
        'charge.dispute.created'          => 'charge.dispute.created',
        'charge.dispute.funds_withdrawn'  => 'charge.dispute.funds_withdrawn',
        'charge.dispute.closed'           => 'charge.dispute.closed',

        // ===== ASYNC / PENDING =====
        'payment_intent.processing'       => 'payment_intent.processing',
        'payment_intent.requires_action'  => 'payment_intent.requires_action',
    ];


    // public function __construct()
    // {
    //     //         PaymentGateway::updateOrCreate(
    //     //     ['gateway_name' => 'stripe'], // Unique identifier
    //     //     [
    //     //         'label' => 'Main Stripe Account',
    //     //         'credentials' => json_encode([ 
    //     //             'api_key' => 'sk_test_123',
    //     //             'secret_key' => 'sk_secret_123',
    //     //         ]),
    //     //         'is_active' => true,
    //     //         'is_default' => true,
    //     //         'mode' => 'live',
    //     //     ]
    //     // );

    //     $this->stripe_secret = PaymentGateway::where('gateway_name', 'stripe')->first()['credentials']['secret_key'] ?? null;
    //     $this->stripe_webhook_secret = PaymentGateway::where('gateway_name', 'stripe')->first()['credentials']['webhook_secret'] ?? null;

    //     $this->stripe_secret = EncryptionHelper::decrypt($this->stripe_secret);
    //     $this->stripe_webhook_secret = EncryptionHelper::decrypt($this->stripe_webhook_secret);

    //     $this->stripe = new StripeClient(
    //         $this->stripe_secret
    //         // config('payments.stripe.secret')
    //         // env('STRIPE_SECRET')
    //     );
    // }


    public function __construct()
    {
        $gateway = PaymentGateway::where('gateway_name', 'stripe')->first();

        if ($gateway && $gateway->credentials) {
            $credentials = is_array($gateway->credentials)
                ? $gateway->credentials
                : json_decode($gateway->credentials, true);

            $this->stripe_secret = $credentials['secret_key'] ?? null;
            $this->stripe_webhook_secret = $credentials['webhook_secret'] ?? null;

            if ($this->stripe_secret) {
                $this->stripe_secret = EncryptionHelper::decrypt($this->stripe_secret);
                $this->stripe = new \Stripe\StripeClient($this->stripe_secret);
            }

            if ($this->stripe_webhook_secret) {
                $this->stripe_webhook_secret = EncryptionHelper::decrypt($this->stripe_webhook_secret);
            }
        } else {
            throw new \Exception("Stripe credentials not found in the database.");
        }
    }

    public function createPayment(array $data): array
    {
        \Log::info('Creating Stripe payment', ['data' => $data]);

        // Validate member_registration_id is present
        if (empty($data['metadata']['member_registration_id'])) {
            throw new \InvalidArgumentException(
                'member_registration_id is required in metadata to create a payment'
            );
        }

        $intent = $this->stripe->paymentIntents->create([
            'amount' => $data['amount'],
            'currency' => $data['currency'],
            'receipt_email' => $data['email'] ?? null,
            'metadata' => [
                'member_registration_id' => $data['metadata']['member_registration_id'],
                'membership_type_id' => $data['metadata']['membership_type_id'] ?? null,
            ],
            'automatic_payment_methods' => [
                'enabled' => true,
                'allow_redirects' => 'never', // 🔥 REQUIRED
            ],
        ]);

        // Create transaction
        MemberPaymentTransaction::create([
            'member_registration_id' => $data['metadata']['member_registration_id'],
            'reference' => $intent->id,
            'transaction_reference' => $intent->id,
            'gateway' => 'stripe',
            'amount' => $intent->amount ?? 0,
            'currency' => $intent->currency ?? 'usd',
            'status' => 'payment_intent.pending',
            'payment_date' => now(),
            'sender_response' => json_decode(json_encode($intent)),
        ]);

        return [
            'reference' => $intent->id,
            'client_secret' => $intent->client_secret,
            'raw' => $intent,
        ];
    }

    public function createPayment1(array $data): array
    {
        if (empty($data['metadata']['member_registration_id'])) {
            throw new \InvalidArgumentException(
                'member_registration_id is required to create a payment'
            );
        }

        $intent = $this->stripe->paymentIntents->create([
            'amount' => $data['amount'],
            'currency' => $data['currency'],
            'receipt_email' => $data['email'] ?? null,
            'metadata' => $data['metadata'] ?? [],
        ]);


        // ✅ USE $intent (NOT $object)
        MemberPaymentTransaction::create([
            'member_registration_id' => $data['metadata']['member_registration_id'],
            'reference' => $intent->id,
            'transaction_reference' => $intent->id,
            'gateway' => 'stripe',
            'amount' => $data['amount'],
            'currency' => $intent->currency,
            'status' => 'payment_intent.created',
            'payment_date' => now(),
            'sender_response' => $intent,
        ]);

        return [
            'reference' => $intent->id,
            'client_secret' => $intent->client_secret,
            'raw' => $intent,
        ];
    }


    public function verify(string $reference): array
    {
        $intent = $this->stripe->paymentIntents->retrieve($reference);

        return [
            'status' => $intent->status,
            'raw' => $intent,
        ];
    }


    /**
     * Handle webhook call directly inside StripeGateway
     *
     * @param string $rawPayload The raw request body
     * @param string $signatureHeader The Stripe-Signature header
     */
    public function handleWebhook(string $rawPayload, string $signatureHeader): void
    {
        try {
            $event = Webhook::constructEvent(
                $rawPayload,
                $signatureHeader,
                // env('STRIPE_WEBHOOK_SECRET')
                $this->stripe_webhook_secret
            );

            $object = $event->data->object ?? null;

            // Extract member_registration_id from metadata
            // For charge events, try to get from the parent payment_intent if missing
            $memberId = $object->metadata->member_registration_id ?? null;

            // If this is a charge event and member_registration_id is missing, 
            // try to fetch from the parent payment_intent
            if (!$memberId && $event->type === 'charge.succeeded' && isset($object->payment_intent)) {
                try {
                    $paymentIntent = $this->stripe->paymentIntents->retrieve($object->payment_intent);
                    $memberId = $paymentIntent->metadata->member_registration_id ?? null;
                } catch (\Throwable $e) {
                    \Log::warning('Could not retrieve payment intent for charge', [
                        'charge_id' => $object->id,
                        'payment_intent_id' => $object->payment_intent,
                        'error' => $e->getMessage()
                    ]);
                }
            }

            $paymentIntentId = $object->payment_intent ?? $object->id ?? null;

            // Only handle specific events
            $handleEvents = [
                'payment_intent.succeeded',
                'payment_intent.payment_failed',
                'charge.succeeded',
                'charge.failed',
                'payment_intent.canceled'
            ];

            if (!in_array($event->type, $handleEvents)) {
                \Log::info('Stripe webhook ignored', ['event_type' => $event->type]);
                return; // skip processing
            }

            // Skip if we cannot determine member_registration_id
            if (!$memberId) {
                \Log::warning('Stripe webhook skipped: member_registration_id not found', [
                    'event_type' => $event->type,
                    'payment_intent_id' => $paymentIntentId
                ]);
                return;
            }

            // // Now safe to use match
            // $status = match ($event->type) {
            //     'payment_intent.succeeded', 'charge.succeeded' => 'success',
            //     'payment_intent.payment_failed', 'charge.failed' => 'failed',
            //     'payment_intent.canceled' => 'canceled',
            // };


            // 🧠 Event → Status mapping
            $status = self::STRIPE_EVENT_STATUS_MAP[$event->type] ?? null;

            if (!$status) {
                \Log::info('Stripe webhook ignored', [
                    'event_type' => $event->type
                ]);
                return;
            }

            // Prevent duplicate transaction
            $transactionReference = $paymentIntentId . '.' . $event->type;
            if (MemberPaymentTransaction::where('transaction_reference', $transactionReference)->exists()) {
                \Log::info('Stripe webhook duplicate ignored', ['reference' => $transactionReference]);
                return;
            }

            // Create transaction
            MemberPaymentTransaction::create([
                'member_registration_id' => $memberId,
                'reference' => $transactionReference,
                'gateway' => 'stripe',
                'amount' => $object->amount ?? 0,
                'currency' => $object->currency ?? 'usd',
                'status' => $status,
                'gateway_response' => json_decode(json_encode($event)),
                'transaction_reference' => $transactionReference,
                'payment_date' => now(),
                'sender_response' => json_decode(json_encode($event)),
                'provider_response' => json_decode(json_encode($object)),
            ]);

            // // Mark member as paid if success
            // if ($status === 'success' && $memberId) {
            //     $member = MemberRegistration::find($memberId);
            //     if ($member) {
            //         $member->payment_received = true;
            //         $member->payment_date = now();
            //         $member->payment_receipt_number = $transactionReference;
            //         $member->save();
            //     }
            // }

            \Log::info('Stripe webhook processed', [
                'member_id' => $memberId,
                'payment_intent' => $paymentIntentId,
                'status' => $status,
            ]);
        } catch (\Throwable $e) {
            \Log::error('Stripe webhook failed', ['error' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);
            abort(500, 'Webhook processing failed');
        }
    }
}
