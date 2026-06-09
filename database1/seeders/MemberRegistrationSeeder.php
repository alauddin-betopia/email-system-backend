<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\MemberRegistration;
use App\Models\Panel;
use App\Models\MembershipType;
use App\Models\User;
use Faker\Factory as Faker;
use Illuminate\Support\Str;

class MemberRegistrationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */

    public function run(): void
    {
        $faker = Faker::create();

        $panelIds = Panel::pluck('id')->toArray();
        $membershipTypeIds = MembershipType::pluck('id')->toArray();
        $userIds = User::pluck('id')->toArray();

        if (empty($panelIds) || empty($membershipTypeIds) || empty($userIds)) {
            $this->command->info('Please ensure PanelSeeder, MembershipTypeSeeder, and UserSeeder have been run first.');
            return;
        }

        for ($i = 0; $i < 50; $i++) { // Create 50 member registrations
            $dob = $faker->dateTimeBetween('-70 years', '-18 years');
            $is18OrAbove = $dob <= now()->subYears(18);

            $status = $faker->randomElement(['registered', 'disputed', 'rejected']);
            // $status = $faker->randomElement(['pending', 'approved', 'disputed']);
            $approvedAt = null;
            $reviewedBy = null;
            $reviewedAt = null;
            $disputeReason = null;

            if ($status === 'approved') {
                $approvedAt = $faker->dateTimeBetween($dob, 'now');
                $reviewedAt = $faker->dateTimeBetween($approvedAt->format('Y-m-d H:i:s'), 'now');
                $reviewedBy = $faker->randomElement(['Admin User', 'Moderator User']);
            } elseif ($status === 'disputed') {
                $disputeReason = $faker->sentence();
                $reviewedAt = $faker->dateTimeBetween($dob, 'now');
                $reviewedBy = $faker->randomElement(['Admin User', 'Moderator User']);
            }

            $paymentReceived = $faker->boolean(10); // 70% chance of payment received
            $paymentDate = $paymentReceived ? $faker->dateTimeBetween($dob, 'now') : null;
            $paymentReceiptNumber = $paymentReceived ? 'RCPT-' . Str::random(8) : null;

            $votedAt = $faker->boolean(40) && $status === 'approved' ? $faker->dateTimeBetween($approvedAt ?? $dob, 'now') : null;

            MemberRegistration::create([
                'code' => 'MEM-' . Str::padLeft($i + 1, 4, '0'),
                'uuid' => (string) Str::uuid(),
                'first_name' => $faker->firstName,
                'last_name' => $faker->lastName,
                'date_of_birth' => $dob,
                'is_18_or_above' => $is18OrAbove,
                'gender' => strtolower($faker->randomElement(['male', 'female', 'other', 'prefer_not_to_say'])),
                'email' => "junedahmedchowdhury1@gmail.com",
                'phone' => $faker->phoneNumber,
                'address' => $faker->address,
                'national_id' => $faker->unique()->numerify('##########'),
                'photo_url' => "https://via.placeholder.com/150",
                'photo_filename' => $faker->word . '.jpg',
                'photo_uploaded_at' => $faker->dateTimeBetween($dob, 'now'),
                'voter_id_generated' => $faker->boolean(80),
                'panel_id' => $faker->randomElement($panelIds),
                'membership_type_id' => $faker->randomElement($membershipTypeIds),
                'status' => $status,
                'drivers_license_number' => $faker->boolean(60) ? Str::upper(Str::random(2) . $faker->numerify('########')) : null,
                'drivers_license_expiry' => $faker->boolean(60) ? $faker->dateTimeBetween('now', '+10 years') : null,
                // 'reviewed_by' => $reviewedBy,
                // 'reviewed_at' => $reviewedAt,
                // 'approved_at' => $approvedAt,
                // 'acknowledged_status' => true,
                'dispute_reason' => $disputeReason,
                // 'voted_at' => $votedAt,
                // 'payment_received' => $paymentReceived,
                // 'payment_date' => $paymentDate,
                // 'payment_receipt_number' => $paymentReceiptNumber,

                'created_by' => $faker->randomElement($userIds),
                'registered_at' => $faker->dateTimeBetween($dob, 'now'),
                'created_at' => now(),
                'updated_at' => now(),
                
            ]);
        }
    }
}
