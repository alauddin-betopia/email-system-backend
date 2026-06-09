<?php

namespace App\Http\Controllers\Helpers;

use App\Models\VoterRegistration;

class Helper
{
    /**
     * Generate a formatted ID with a prefix, date, and padded ID.
     *
     * @param string $prefix
     * @param int $id
     * @return string
     */

    public static function generateFormattedID($prefix, $id)
    {
        // Pads the ID to 4 digits
        $formattedID = str_pad($id, 4, '0', STR_PAD_LEFT);

        // Get current date in 'YYYYMM' format (e.g., '202411')
        $date = now()->format('Ym');

        // Return the formatted ID with prefix, date, and padded ID
        return "{$prefix}-{$date}-{$formattedID}";
    }

    public function stripePaymentFeeCalculation($amount)
    {
        $targetNet = $amount; // net including VAT
        $vatPercentage = env('VAT_PERCENTAGE', 0) / 100; // 0.03
        $stripeFixed = env('STRIPE_TRANSACTION_FEE', 0); // 0.30
        $stripePercent = 0.029; // 2.9%

        // gross up for Stripe fee
        $grossAmount = ($targetNet + $stripeFixed) / (1 - $stripePercent);

        $totalAmountInCents = round($grossAmount * 100);

        return $totalAmountInCents;
    }

    public static function generateVoterId($voter)
    {
        // Fetch voter model if only ID is passed
        $voter = $voter instanceof VoterRegistration ? $voter : VoterRegistration::find($voter);

        // Use initials or fallback to 'X'
        $first = strtoupper(substr(trim($voter->first_name ?? ''), 0, 1) ?: 'X');
        $last = strtoupper(substr(trim($voter->last_name ?? ''), 0, 1) ?: 'X');

        do {
            // Generate base voter ID (no random)
            $epoch = (string) time();
            $unique = str_pad(substr($epoch, -6), 6, '0', STR_PAD_LEFT);

            $voter_id_generated = "{$first}{$last}{$unique}";

            // If already exists, wait 1 second and try again (time() changes)
            if (VoterRegistration::where('voter_id_generated', $voter_id_generated)->exists()) {
                sleep(1); // ensure new epoch second
            } else {
                break;
            }
        } while (true);

        return $voter_id_generated;
    }
}
