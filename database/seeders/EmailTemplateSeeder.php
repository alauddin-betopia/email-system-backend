<?php

namespace Database\Seeders;

use Illuminate\Support\Str;
use App\Models\EmailTemplate;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class EmailTemplateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $templates = [
            [
                'code' => 'TEMP-' . rand(999, 9999),
                'uuid'      => Str::uuid(),
                'name'      => 'Welcome Email',

                'body' => '
                    <h2>Hello {{name}},</h2>
                    <p>Welcome to our platform! We are excited to have you with us.</p>
                    <p>Let us know if you need any help.</p>
                    <br>
                    <p>Regards,<br>Support Team</p>
                ',
                'created_by' => 1,
                'updated_by' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'code' => 'TEMP-' . rand(999, 9999),
                'uuid'      => Str::uuid(),
                'name'      => 'Password Reset',

                'body' => '
                    <h2>Password Reset Request</h2>
                    <p>We received a request to reset your password.</p>
                    <p>Click the link below to reset:</p>
                    <a href="{{reset_link}}">Reset Password</a>
                    <p>If you didn’t request this, ignore this email.</p>
                ',
                'created_by' => 1,
                'updated_by' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'code' => 'TEMP-' . rand(999, 9999),
                'uuid'      => Str::uuid(),
                'name'      => 'Marketing - Promo Offer',
               
                'body' => '
                    <h2>Exclusive Offer Inside!</h2>
                    <p>Hey {{name}},</p>
                    <p>We are giving you a special discount for a limited time.</p>
                    <p><strong>Use Coupon Code:</strong> {{coupon}}</p>
                    <p>Hurry! Offer expires soon.</p>
                ',
                'created_by' => 1,
                'updated_by' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
                ];

        foreach ($templates as $template) {
            EmailTemplate::updateOrCreate(
                ['name' => $template['name']],
                $template
            );
        }
    }
}
