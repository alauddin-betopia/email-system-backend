<?php

namespace Database\Seeders;

use App\Models\Campaign;
use Illuminate\Support\Str;
use App\Models\EmailTemplate;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class CampaignSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $templates = EmailTemplate::all();

        $subjects = [
            'Welcome to Our Service!',
            'Great News for You!',
            'A Special Update Inside',
            'Your Account Information',
            'Important Notification',
            'We Have Something for You!',
            'Your Requested Details',
            'Action Required',
            'Latest Update Just for You',
            'Hello from Our Team!',
        ];

        foreach ($templates as $template) {
            Campaign::updateOrCreate(
                [
                    'email_template_id' => $template->id, // unique condition
                ],
                [
                    'code' => 'CAMP-' . rand(1000, 9999),
                    'uuid' => Str::uuid(),
                    'name' => 'Welcome Campaign for ' . $template->name,
                    'subject' => $subjects[array_rand($subjects)],
                    'status' => Campaign::STATUS_DRAFT,
                    'cc_emails' => json_encode(['admin@example.com']),
                    'created_by' => 1,
                    'updated_by' => 1,
                ]
            );
        }
    }
}
