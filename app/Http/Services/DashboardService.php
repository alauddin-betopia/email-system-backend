<?php

namespace App\Http\Services;

use App\Models\MembershipType;
use App\Models\Panel;
use App\Models\User;
use App\Models\VoterRegistration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
// use Illuminate\Support\Facades\Mail;
// use App\Mail\RegistrationConfirmation;


class DashboardService
{
    /**
     * Get voter registration statistics and user counts
     *
     * @param Request $request
     * @return array
     */
    
    public function index(Request $request)
    {
        try {
            $user = auth()->user();
            $roleNames = $user ? $user->getRoleNames()->toArray() : [];
            $isGlobalAdmin = in_array('Super Admin', $roleNames) || in_array('Election Commission', $roleNames);
            $isPanelAdmin = in_array('Panel Admin', $roleNames);

            /** ---------------------------------------------
             * 1. Status Counts (pending / approved / disputed)
             * --------------------------------------------- */
            $statusCounts = VoterRegistration::when(
                !$isGlobalAdmin && $user,
                fn($q) =>
                $q->where('panel_id', $user->panel_id)
            )

                ->select('status')
                ->selectRaw('COUNT(*) as count')
                ->groupBy('status')
                ->pluck('count', 'status')
                ->toArray();

            // $allStatuses = ['pending', 'approved', 'disputed'];
            $allStatuses = ['registered', 'disputed', 'rejected'];
            foreach ($allStatuses as $status) {
                $statusCounts[$status] = $statusCounts[$status] ?? 0;
            }

            /** ---------------------------------------------
             * 2. Total Voters per Panel
             * --------------------------------------------- */
            $totalVotersByPanelQuery = Panel::leftJoin('voter_registrations', 'voter_registrations.panel_id', '=', 'panels.id')
                ->whereNotNull('voter_id_generated')
                ->select('panels.name', \DB::raw('COUNT(voter_registrations.id) as total_voters'))
                ->groupBy('panels.id', 'panels.name');

            if ($isPanelAdmin && $user) {
                $totalVotersByPanelQuery->where('panels.id', $user->panel_id);
            }

            $totalVotersByPanel = $totalVotersByPanelQuery
                ->pluck('total_voters', 'panels.name')
                ->toArray();




            /** ---------------------------------------------
             * 3. User Counts by Role
             * --------------------------------------------- */
            $roles = ['Super Admin', 'Election Commission', 'Panel Admin', 'Voter'];
            $userCountsByRole = [];
            foreach ($roles as $role) {
                $userCountsByRole[$role] = User::role($role)->count();
            }

            /** ---------------------------------------------
             * 4. Payment & Membership Stats
             * --------------------------------------------- */
            $paymentQuery = VoterRegistration
            // ::where('old_data', false)
            // ->join('membership_types', 'membership_types.id', '=', 'voter_registrations.membership_type_id');
            ::join('membership_types', 'membership_types.id', '=', 'voter_registrations.membership_type_id');
            if ($isPanelAdmin && $user) {
                $paymentQuery->where('voter_registrations.panel_id', $user->panel_id);
            }

            $approvedPaidAmount = (clone $paymentQuery)
                // ->where('voter_registrations.status', 'approved')
                ->where('voter_registrations.payment_received', true)
                ->sum('membership_types.fee');

            // ->orWhere('voter_registrations.voter_id_generated', '!=', NULL)
            $pendingPaymentAmount = (clone $paymentQuery)
                ->where('voter_registrations.payment_received', false)
                ->where('voter_registrations.old_data', false)
                ->sum('membership_types.fee');

            $paidDisputedAmount = (clone $paymentQuery)
                ->where('voter_registrations.status', 'disputed')
                // ->where('voter_registrations.payment_received', true)
                ->sum('membership_types.fee');

            $total_voters = (clone $paymentQuery)
                ->where('voter_registrations.voter_id_generated', '!=', NULL)
                ->count();

            $standardMembers = (clone $paymentQuery)
                ->where('membership_types.id', 1)
                ->count();

            $lifeMembers = (clone $paymentQuery)
                ->where('membership_types.id', 2)
                ->count();

            /** ---------------------------------------------
             * 5. Panel-wise Breakdown of Payments
             * --------------------------------------------- */


            $panelWisePaymentsQuery = Panel::leftJoin('voter_registrations', 'voter_registrations.panel_id', '=', 'panels.id')
                // ->where('voter_registrations.old_data', false)
                ->leftJoin('membership_types', 'membership_types.id', '=', 'voter_registrations.membership_type_id')
                ->select(
                    'panels.id as panel_id',
                    'panels.name as panel_name',

                    // \DB::raw("SUM(CASE WHEN voter_registrations.payment_received = false THEN membership_types.fee ELSE 0 END) as total_pending_amount"),
                    // \DB::raw("SUM(CASE WHEN voter_registrations.payment_received = false AND voter_registrations.membership_type_id = 2 THEN membership_types.fee ELSE 0 END) as total_pending_amount_life_member"),
                    // \DB::raw("SUM(CASE WHEN voter_registrations.payment_received = false AND voter_registrations.membership_type_id = 1 THEN membership_types.fee ELSE 0 END) as total_pending_amount_standard_member"),


                    // OR voter_registrations.voter_id_generated IS NOT NULL
\DB::raw("
SUM(
    CASE 
    WHEN voter_registrations.payment_received = false 
            THEN membership_types.fee 
            ELSE 0 
        END
    ) as total_pending_amount
"),

// OR voter_registrations.voter_id_generated IS NOT NULL
\DB::raw("
SUM(
    CASE 
    WHEN voter_registrations.payment_received = false 
    AND voter_registrations.membership_type_id = 2
            THEN membership_types.fee 
            ELSE 0 
        END
    ) as total_pending_amount_life_member
"),

// OR voter_registrations.voter_id_generated IS NOT NULL
\DB::raw("
SUM(
    CASE 
    WHEN voter_registrations.payment_received = false 
    AND voter_registrations.membership_type_id = 1
            THEN membership_types.fee 
            ELSE 0 
        END
    ) as total_pending_amount_standard_member
"),



                    // ---- TOTAL PAID / PENDING ----
                    \DB::raw("SUM(CASE WHEN voter_registrations.payment_received = true THEN membership_types.fee ELSE 0 END) as total_paid_amount"),
                    
                    // ---- LIFE MEMBERSHIP (id = 2) ----
                    \DB::raw("SUM(CASE WHEN voter_registrations.payment_received = true AND voter_registrations.membership_type_id = 2 THEN membership_types.fee ELSE 0 END) as total_paid_amount_life_membership"),
                    
                    // AND voter_registrations.voter_id_generated IS NOT NULL
                    \DB::raw("COUNT(CASE WHEN voter_registrations.membership_type_id = 2 
                     THEN 1 END) as total_life_member"),
                    
                    // ---- STANDARD MEMBERSHIP (id = 1) ----
                    \DB::raw("SUM(CASE WHEN voter_registrations.payment_received = true AND voter_registrations.membership_type_id = 1 THEN membership_types.fee ELSE 0 END) as total_paid_amount_standard_membership"),
                    // AND voter_registrations.voter_id_generated IS NOT NULL
                    \DB::raw("COUNT(CASE WHEN voter_registrations.membership_type_id = 1
                      THEN 1 END) as total_standard_member"),
                    
                    // ---- TOTAL VOTERS ----
                    \DB::raw("COUNT(CASE WHEN voter_registrations.voter_id_generated IS NOT NULL THEN 1 END) as total_voters"),

                    // ---- TOTAL PENDING MEMBERS ----
                    // \DB::raw("COUNT(CASE WHEN voter_registrations.voter_id_generated IS NULL THEN 1 END) as total_pending_members"),

                    // OR voter_registrations.voter_id_generated IS NULL
                    \DB::raw("
                        COUNT(
                            CASE 
                                WHEN voter_registrations.payment_received = false
                                THEN 1 
                            END
                        ) as total_pending_members
                    "),

                    // ---- TOTAL MEMBERS (life + standard) ----
                    \DB::raw("COUNT(CASE WHEN voter_registrations.voter_id_generated IS NOT NULL THEN 1 END) as total_member"),

                    // ---- STATUS COUNTS ----
                    \DB::raw("COUNT(CASE WHEN voter_registrations.status = 'registered' THEN 1 END) as total_registered_members"),
                    \DB::raw("COUNT(CASE WHEN voter_registrations.status = 'disputed' THEN 1 END) as total_disputed_members"),
                    \DB::raw("COUNT(CASE WHEN voter_registrations.status = 'rejected' THEN 1 END) as total_rejected_members")
                )
                ->groupBy('panels.id', 'panels.name');

            if ($isPanelAdmin && $user) {
                $panelWisePaymentsQuery->where('panels.id', $user->panel_id);
            }

            $panelWiseSummary = $panelWisePaymentsQuery->get()->map(function ($item) {
                return [
                    'panel_id' => $item->panel_id,
                    'panel_name' => $item->panel_name,
                    'total_paid_amount' => number_format($item->total_paid_amount, 2, '.', ''),
                    'total_paid_amount_life_member' => number_format($item->total_paid_amount_life_membership, 2, '.', ''),
                    'total_paid_amount_standard_member' => number_format($item->total_paid_amount_standard_membership, 2, '.', ''),
                    'total_pending_amount' => number_format($item->total_pending_amount, 2, '.', ''),
                    'total_pending_amount_life_member' => number_format($item->total_pending_amount_life_member, 2, '.', ''),
                    'total_pending_amount_standard_member' => number_format($item->total_pending_amount_standard_member, 2, '.', ''),
                    'total_voters' => (int) $item->total_voters,
                    'total_life_member' => (int) $item->total_life_member,
                    'total_standard_member' => (int) $item->total_standard_member,
                    'total_pending_members' => (int) $item->total_pending_members,
                    'total_member' => (int) $item->total_member,
                    'total_registered_members' => (int) $item->total_registered_members,
                    'total_disputed_members' => (int) $item->total_disputed_members,
                    'total_rejected_members' => (int) $item->total_rejected_members,
                ];
            })->values();


            // -------------------------------------
            // MEMBERSHIP TYPE
            // -------------------------------------

            // $membershipWiseSummary = MembershipType::leftJoin('voter_registrations', 'voter_registrations.membership_type_id', '=', 'membership_types.id')
            //     ->select(
            //         'membership_types.id as membership_id',
            //         'membership_types.name as membership_name',
            //         \DB::raw("COUNT(DISTINCT voter_registrations.id) as total_voters"),
            //         \DB::raw("SUM(CASE WHEN voter_registrations.payment_received = true THEN membership_types.fee ELSE 0 END) as total_paid_amount"),
            //         \DB::raw("SUM(CASE WHEN voter_registrations.payment_received = false OR voter_registrations.payment_received IS NULL THEN membership_types.fee ELSE 0 END) as total_pending_amount")
            //     );

            // if ($isPanelAdmin && $user) {
            //     $membershipWiseSummary->where('voter_registrations.panel_id', $user->panel_id);
            // }

            // $membershipWiseSummary = $membershipWiseSummary
            //     ->groupBy('membership_types.id', 'membership_types.name')
            //     ->get()
            //     ->map(function ($item) {
            //         return [
            //             'membership_id' => $item->membership_id,
            //             'membership_name' => $item->membership_name,
            //             'total_voters' => (int) $item->total_voters,
            //             'total_paid_amount' => number_format($item->total_paid_amount, 2, '.', ''),
            //             'total_pending_amount' => number_format($item->total_pending_amount, 2, '.', ''),
            //             'total_stripe_transaction_amount' => 0,
            //             'total_stripe_transaction_fee' => 0,
            //         ];
            //     })
            //     ->values(); // <-- REMOVE keyBy('membership_id')


            $membershipWiseSummary = MembershipType::leftJoin('voter_registrations', 'voter_registrations.membership_type_id', '=', 'membership_types.id')
                ->select(
                    'membership_types.id as membership_id',
                    'membership_types.name as membership_name',

                    \DB::raw("COUNT(DISTINCT voter_registrations.id) as total_voters"),

                    // Paid = fee * count of paid members
                    \DB::raw("COALESCE(SUM(CASE WHEN voter_registrations.payment_received = true THEN membership_types.fee ELSE 0 END), 0) AS total_paid_amount"),

                    // Pending = fee * count of unpaid members
                    \DB::raw("COALESCE(SUM(CASE WHEN voter_registrations.payment_received = false THEN membership_types.fee ELSE 0 END), 0) AS total_pending_amount")
                );

            // Panel admin filter (must be applied safely)
            if ($isPanelAdmin && $user) {
                $membershipWiseSummary->where(function ($q) use ($user) {
                    $q->where('voter_registrations.panel_id', $user->panel_id)
                        ->orWhereNull('voter_registrations.panel_id'); // keep membership types with no voters
                });
            }

            $membershipWiseSummary = $membershipWiseSummary
                ->groupBy('membership_types.id', 'membership_types.name')
                ->get()
                ->map(function ($item) {
                    return [
                        'membership_id' => $item->membership_id,
                        'membership_name' => $item->membership_name,
                        'total_voters' => (int) $item->total_voters,
                        'total_paid_amount' => number_format($item->total_paid_amount, 2, '.', ''),
                        'total_pending_asaamount' => number_format($item->total_pending_amount, 2, '.', ''),
                        'total_stripe_transaction_amount' => "0.00",
                        'total_stripe_transaction_fee' => "0.00",
                    ];
                })
                ->values();





            // -------------------------------------
            // END MEMBERSHIP TYPE
            // -------------------------------------


            // Payment transaction
            $paymentsSummaryQuery = \DB::table('payment_transactions')
                ->join('payment_methods', 'payment_transactions.payment_method_id', '=', 'payment_methods.id')
                ->select(
                    'payment_methods.name as method_name',
                    \DB::raw('COUNT(payment_transactions.id) as total_transactions'),
                    \DB::raw('SUM(payment_transactions.amount) as total_amount')
                )
                ->where('payment_transactions.status', 'success')
                ->groupBy('payment_methods.name');

            // Restrict for panel admin (if required)
            if ($isPanelAdmin && $user) {
                $paymentsSummaryQuery->join('voter_registrations', 'payment_transactions.voter_registration_id', '=', 'voter_registrations.id')
                    ->where('voter_registrations.panel_id', $user->panel_id);
            }

            $paymentsSummary = $paymentsSummaryQuery->get();

            // Convert to structured array
            $payments_summary = [
                'count_stripe_transaction' => 0,
                'count_stripe_transaction_amount' => 0,
                'count_cash_transaction' => 0,
                'count_cash_transaction_amount' => 0,
            ];

            foreach ($paymentsSummary as $payment) {
                $method = strtolower($payment->method_name);
                if ($method === 'stripe') {
                    $payments_summary['count_stripe_transaction'] = (int) $payment->total_transactions;
                    $payments_summary['count_stripe_transaction_amount'] = number_format($payment->total_amount, 2, '.', '')/100;
                } elseif ($method === 'cash') {
                    $payments_summary['count_cash_transaction'] = (int) $payment->total_transactions;
                    $payments_summary['count_cash_transaction_amount'] = number_format($payment->total_amount, 2, '.', '');
                }
            }

          // Calculate Stripe-specific membership fee vs transaction total
            $stripeDetailsQuery = \DB::table('payment_transactions')
                ->join('voter_registrations', 'voter_registrations.id', '=', 'payment_transactions.voter_registration_id')
                ->join('membership_types', 'membership_types.id', '=', 'voter_registrations.membership_type_id')
                ->select(
                    \DB::raw('
                        SUM(CASE WHEN voter_registrations.membership_type_id = 1 THEN membership_types.fee ELSE 0 END) as total_standard_member_fee_stripe
                    '),
                    \DB::raw('
                        SUM(CASE WHEN voter_registrations.membership_type_id = 2 THEN membership_types.fee ELSE 0 END) as total_life_member_fee_stripe
                    '),
                    \DB::raw('
                        SUM(payment_transactions.amount) as total_stripe_transaction_amount
                    ')
                )
                ->where('payment_transactions.status', 'success')
                ->where('payment_transactions.payment_method_id', 2); // Stripe only

            if ($isPanelAdmin && $user) {
                $stripeDetailsQuery->where('voter_registrations.panel_id', $user->panel_id);
            }

            $stripeDetails = $stripeDetailsQuery->first();

            // Normalize values
            $total_standard_member_fee_stripe = $stripeDetails->total_standard_member_fee_stripe ?? 0;
            $total_life_member_fee_stripe = $stripeDetails->total_life_member_fee_stripe ?? 0;
            $total_stripe_transaction_amount = ($stripeDetails->total_stripe_transaction_amount ?? 0) / 100; // Stripe stores in cents?

            // Total membership fee (expected)
            $total_membership_fee_stripe = $total_standard_member_fee_stripe + $total_life_member_fee_stripe;

            // Extra = what Stripe charged as fee
            $total_stripe_transaction_fee = $total_stripe_transaction_amount - $total_membership_fee_stripe;



            // // 🔹 Step 1: Base membership summary from membership_types
            // $membershipWiseSummary = MembershipType::leftJoin('voter_registrations', 'voter_registrations.membership_type_id', '=', 'membership_types.id')
            //     ->where('voter_registrations.old_data', false)
            //     ->select(
            //         'membership_types.id as membership_id',
            //         'membership_types.name as membership_name',
            //         \DB::raw("COUNT(DISTINCT voter_registrations.id) as total_voters"),
            //         \DB::raw("SUM(CASE WHEN voter_registrations.payment_received = true THEN membership_types.fee ELSE 0 END) as total_paid_amount"),
            //         \DB::raw("COALESCE(SUM(CASE WHEN voter_registrations.payment_received = false THEN membership_types.fee ELSE 0 END), 0) AS total_pending_amount")

            //                 // \DB::raw("SUM(CASE WHEN voter_registrations.payment_received = false OR voter_registrations.payment_received IS NULL THEN membership_types.fee ELSE 0 END) as total_pendinasag_amount")
            //             );


            $membershipWiseSummary = MembershipType::leftJoin('voter_registrations', 'voter_registrations.membership_type_id', '=', 'membership_types.id')
                ->select(
                    'membership_types.id as membership_id',
                    'membership_types.name as membership_name',

                    // Count only voters with voter_id_generated
                    \DB::raw("COUNT(DISTINCT CASE WHEN voter_registrations.voter_id_generated IS NOT NULL THEN voter_registrations.id END) AS total_voters"),

                    // Paid amount: sum only where voter_id_generated IS NOT NULL and payment_received = true
                    \DB::raw("SUM(CASE WHEN voter_registrations.voter_id_generated IS NOT NULL AND voter_registrations.payment_received = true THEN membership_types.fee ELSE 0 END) AS total_paid_amount"),

                    // Pending amount: sum only where voter_id_generated IS NOT NULL and payment_received = false
                    \DB::raw("SUM(CASE WHEN voter_registrations.voter_id_generated IS NOT NULL AND voter_registrations.payment_received = false 
                    
                    AND voter_registrations.old_data = false
                    
                    THEN membership_types.fee ELSE 0 END) AS total_pending_amount")
                );


            if ($isPanelAdmin && $user) {
    $membershipWiseSummary->where('voter_registrations.panel_id', $user->panel_id);
}

$membershipWiseSummary = $membershipWiseSummary
    ->groupBy('membership_types.id', 'membership_types.name')
    ->get()
    ->map(function ($item) {
        return [
            'membership_id' => $item->membership_id,
            'membership_name' => $item->membership_name,
            'total_voters' => (int) $item->total_voters,
            'total_paid_amount' => number_format($item->total_paid_amount, 2, '.', ''),
            'total_pending_amount' => number_format($item->total_pending_amount, 2, '.', ''),
            'total_stripe_transaction_amount' => 0,
            'total_stripe_transaction_fee' => 0,
        ];
    })
    ->values(); // <-- keep this


// 🔹 Step 2: Get Stripe payments per membership type
// We'll also compute the expected member fee for those successful Stripe transactions
// (sum of membership_types.fee for voter_registrations that have a successful Stripe transaction).
    $stripeSummary = \DB::table('payment_transactions')
        ->join('voter_registrations', 'voter_registrations.id', '=', 'payment_transactions.voter_registration_id')
        // ->where('voter_registrations.old_data', false)
        ->join('membership_types', 'membership_types.id', '=', 'voter_registrations.membership_type_id')
        ->select(
            'voter_registrations.membership_type_id',
            \DB::raw('SUM(payment_transactions.amount) as total_amount'),
            \DB::raw('SUM(membership_types.fee) as expected_member_fee')
        )
        ->where('payment_transactions.status', 'success')
        ->where('payment_transactions.payment_method_id', 2); // Stripe only

    if ($isPanelAdmin && $user) {
        $stripeSummary->where('voter_registrations.panel_id', $user->panel_id);
    }

    $stripeSummary = $stripeSummary->groupBy('voter_registrations.membership_type_id')->get();

    // 🔹 Step 3: Merge Stripe data into membership summary
    // Avoid direct nested modification on Collection items (causes "Indirect modification" PHP notice).
    foreach ($stripeSummary as $stripe) {
        $membershipId = $stripe->membership_type_id;
        $stripeAmount = ($stripe->total_amount ?? 0) / 100; // Stripe stores in cents
        $expectedMemberFee = $stripe->expected_member_fee ?? 0; // membership_types.fee summed (dollars)

        // Safely get the existing item, modify it, then put it back into the Collection
        $existing = $membershipWiseSummary->get($membershipId);
        if ($existing) {
            // Compute stripe fee as transaction_total - expected_member_fee (for those transactions)
            $stripeFee = max($stripeAmount - (float) $expectedMemberFee, 0);

            $existing['total_stripe_transaction_amount'] = number_format($stripeAmount, 2, '.', '');
            $existing['total_stripe_transaction_fee'] = number_format($stripeFee, 2, '.', '');

            // Put modified item back into the collection
            $membershipWiseSummary->put($membershipId, $existing);
        }
    }

    // 🔹 Step 4: Re-index and convert to array
    $membershipWiseSummary = $membershipWiseSummary->map(function ($item) use ($stripeSummary) {
        // Find Stripe data for this membership type
        $stripeData = $stripeSummary->firstWhere('membership_type_id', $item['membership_id']);

        $totalStripeAmount = $stripeData ? ($stripeData->total_amount / 100) : 0;
        // expected_member_fee represents the sum of membership_types.fee for registrations
        // that have successful Stripe transactions (already in dollars)
        $expectedMemberFee = $stripeData ? ($stripeData->expected_member_fee ?? 0) : 0;
        $totalStripeFee = max($totalStripeAmount - (float) $expectedMemberFee, 0);

        $paidAmount = (float) ($item['total_paid_amount'] ?? 0);
        return [
            'membership_id' => $item['membership_id'],
            'membership_name' => $item['membership_name'],
            'total_voters' => $item['total_voters'],
            'total_paid_amount' => number_format($paidAmount, 2, '.', ''),
            'total_pending_amount' => number_format($item['total_pending_amount'], 2, '.', ''),
            'total_stripe_transaction_amount' => number_format($totalStripeAmount, 2, '.', ''),
            'total_stripe_transaction_fee' => number_format($totalStripeFee, 2, '.', ''),
        ];
    });




// // 🔹 Return JSON
// return response()->json([
//     'membership_wise_summary' => $mergedSummary,
// ]);

            /** ---------------------------------------------
             * Final Response
             * --------------------------------------------- */
            return [
                'status_counts' => $statusCounts,
                'total_voters_by_panel' => $totalVotersByPanel,
                'user_counts_by_role' => $userCountsByRole,
                'payment_summary' => [
                    'approved_paid_amount' => $approvedPaidAmount,
                    'pending_payment_amount' => $pendingPaymentAmount,
                    'paid_disputed_amount' => 0,
                ],
                'membership_summary' => [
                    'standard_members' => $standardMembers,
                    'life_members' => $lifeMembers,
                ],
                'panel_wise_summary' => $panelWiseSummary,
                'membership_wise_summary' => $membershipWiseSummary,
                'payment_transaction'=> $payments_summary,
                'total_voters' => $total_voters,
                // 🧾 Stripe & Membership Fee Breakdown
                'stripe_fee_summary' => [
                    'total_stripe_transaction_amount' => number_format($total_stripe_transaction_amount, 2, '.', ''),
                    'total_standard_member_fee_stripe' => number_format($total_standard_member_fee_stripe, 2, '.', ''),
                    'total_life_member_fee_stripe' => number_format($total_life_member_fee_stripe, 2, '.', ''),
                    'total_stripe_transaction_fee' => number_format($total_stripe_transaction_fee, 2, '.', ''),
                ]
            ];
        } catch (\Exception $e) {
            \Log::error("Error fetching dashboard stats: " . $e->getMessage());
            return [
                'error' => 'An error occurred while fetching dashboard stats',
                'details' => $e->getMessage(),
            ];
        }
    }

}

