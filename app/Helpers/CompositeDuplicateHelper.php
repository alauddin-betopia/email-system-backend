<?php
namespace App\Helpers;

use App\Models\Contact;
use Illuminate\Support\Facades\Log;

class CompositeDuplicateHelper
{
    /**
     * Check for duplicate emails within a company
     *
     * @param array $data
     * @param int|null $companyId
     * @return array
     */
    public static function check(array $data, ?int $companyId = null): array
    {
        try {
            // -----------------------------
            // 1. Validate required fields
            // -----------------------------
            $email = trim($data['email'] ?? '');
            
            if (empty($email)) {
                return [
                    'success' => false,
                    'exists' => false,
                    'message' => 'Email is required for duplicate check.',
                    'errors' => ['email' => 'Email is required']
                ];
            }

            // if (empty($companyId)) {
            //     return [
            //         'success' => false,
            //         'exists' => false,
            //         'message' => 'Company ID is required for duplicate check.',
            //         'errors' => ['company_id' => 'Company ID is missing']
            //     ];
            // }

            // -----------------------------
            // 2. Normalize email
            // -----------------------------
            $normalizedEmail = strtolower(trim($email));

            // -----------------------------
            // 3. Check for existing contact with same email in the same company
            // -----------------------------
            $existingContact = Contact::where('email', $normalizedEmail)
                ->where('company_id', $companyId)
                ->whereNull('deleted_at')
                ->first();

            if ($existingContact) {
                return [
                    'success' => true,
                    'exists' => true,
                    'message' => 'Duplicate email found in this company.',
                    'contact_id' => $existingContact->id,
                    'contact_name' => $existingContact->name,
                    'errors' => [
                        'duplicate_email' => "Email '{$normalizedEmail}' already exists in this company.",
                        'existing_contact_id' => $existingContact->id
                    ]
                ];
            }

            // -----------------------------
            // 4. No duplicate found
            // -----------------------------
            return [
                'success' => true,
                'exists' => false,
                'message' => 'No duplicate email found in this company.',
                'errors' => null
            ];

        } catch (\Exception $e) {
            Log::error('Duplicate email check error:', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'data' => $data,
                'company_id' => $companyId
            ]);

            return [
                'success' => false,
                'exists' => false,
                'message' => 'Error checking for duplicates.',
                'errors' => ['internal' => 'Failed to check duplicates: ' . $e->getMessage()]
            ];
        }
    }

    /**
     * Check multiple emails for duplicates in bulk
     *
     * @param array $rows Array of rows with email and company_id
     * @return array
     */
    public static function checkBulk(array $rows): array
    {
        $results = [];
        $emailsByCompany = [];

        // Group emails by company
        foreach ($rows as $index => $row) {
            $companyId = $row['company_id'] ?? null;
            $email = strtolower(trim($row['email'] ?? ''));
            
            if ($companyId && $email) {
                $emailsByCompany[$companyId][] = [
                    'index' => $index,
                    'email' => $email,
                    'row' => $row
                ];
            }
        }

        // Check duplicates per company
        foreach ($emailsByCompany as $companyId => $items) {
            $emails = array_column($items, 'email');
            
            // Find existing contacts with these emails in the company
            $existingContacts = Contact::whereIn('email', $emails)
                ->where('company_id', $companyId)
                ->whereNull('deleted_at')
                ->get()
                ->keyBy('email');

            // Mark duplicates
            foreach ($items as $item) {
                $email = $item['email'];
                
                if (isset($existingContacts[$email])) {
                    $contact = $existingContacts[$email];
                    $results[$item['index']] = [
                        'success' => true,
                        'exists' => true,
                        'message' => 'Duplicate email found in this company.',
                        'contact_id' => $contact->id,
                        'contact_name' => $contact->name,
                        'errors' => [
                            'duplicate_email' => "Email '{$email}' already exists in this company.",
                            'existing_contact_id' => $contact->id
                        ]
                    ];
                } else {
                    $results[$item['index']] = [
                        'success' => true,
                        'exists' => false,
                        'message' => 'No duplicate email found in this company.',
                        'errors' => null
                    ];
                }
            }
        }

        return $results;
    }
}