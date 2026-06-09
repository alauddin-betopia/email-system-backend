<?php

namespace App\Imports;

use App\Helper\GlobalResponse;
use App\Models\VoterRegistration;
use App\Http\Controllers\Helpers\Helper;
use App\Http\Services\VoterRegistrationService;
use App\Models\Contact;
use App\Models\MembershipType;
use App\Models\Panel;
use App\Models\PaymentTransaction;
use DateTime;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\Importable;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;
use Maatwebsite\Excel\Validators\Failure;
use Maatwebsite\Excel\Concerns\ToCollection;
use Illuminate\Support\Collection;
use Illuminate\Validation\ValidationException;
use Carbon\Carbon;

class BatchImportExcelPreValidator implements ToCollection, WithHeadingRow
{
    use Importable;

    protected array $Errors = [];

    // public function collection(Collection $rows)
    // {
    //     Log::info("Starting pre-validation for " . $rows->count() . " rows");

    //     $this->preValidateAllRows($rows);

    //     if (!empty($this->Errors)) {
    //         Log::error("Import failed due to validation errors", ['errors' => $this->Errors]);

    //         // [2026-03-03 11:54:57] local.ERROR: Import failed due to validation errors {"errors":[{"row_number":2,"phone_number":"01700000000","message":"Phone must be numeric and 10 digits."}]} 

    //         throw ValidationException::withMessages([
    //             'import' => [
    //                 'type' => 'issues_found',
    //                 'total_errors' => count($this->Errors),
    //                 'message' => 'Import aborted due to validation issues',
    //                 'errors' => $this->Errors
    //             ]
    //         ]);
    //     }

    //     if (!empty($this->Errors)) {
    //         Log::error("Import failed due to validation errors", ['errors' => $this->Errors]);

    //         // Format errors for display
    //         $errorMessages = [];
    //         foreach ($this->Errors as $error) {
    //             $errorMessages[] = "Row {$error['row_number']}: {$error['message']} (Phone: {$error['phone_number']})";
    //         }

    //         $formattedMessage = "Import aborted due to validation issues:\n" . implode("\n", $errorMessages);

    //         throw ValidationException::withMessages([
    //             'import' => [
    //                 'type' => 'issues_found',
    //                 'total_errors' => count($this->Errors),
    //                 'message' => $formattedMessage,
    //                 'errors' => $this->Errors
    //             ]
    //         ]);
    //     }


    //     Log::info("Pre-validation passed. Ready to import " . $rows->count() . " rows");
    // }

    public function collection(Collection $rows)
    {
        Log::info("Starting pre-validation for " . $rows->count() . " rows");

        $this->preValidateAllRows($rows);

        if (!empty($this->Errors)) {
            Log::error("Import failed due to validation errors", ['errors' => $this->Errors]);

            // Format errors for API output
            $errorDetails = [];
            foreach ($this->Errors as $error) {
                $errorDetails[] = [
                    'row_number' => $error['row_number'],
                    'name'       => $error['name'] ?? null,
                    'email'      => $error['email'] ?? null,
                    'phone'      => $error['phone_number'] ?? null,
                    'dob'        => $error['date_of_birth'] ?? null,
                    'message'    => $error['message'],
                ];
            }

            throw ValidationException::withMessages([
                'import' => [
                    'type' => 'issues_found',
                    'total_errors' => count($this->Errors),
                    'message' => 'Import aborted due to validation issues',
                    'errors' => $errorDetails
                ]
            ]);
        }

        Log::info("Pre-validation passed. Ready to import " . $rows->count() . " rows");
    }

    private function preValidateAllRows(Collection $rows)
    {
        $seenEmails = [];

        foreach ($rows as $index => $row) {
            $rowArray = $row->toArray();
            $rowNumber = $index + 2; // +2 for header

            $name = trim($rowArray['name'] ?? '');
            $email = strtolower(trim($rowArray['email'] ?? ''));
            $phone = $rowArray['phone_number'] ?? null;

            // Required fields
            if (empty($name) || empty($email)) {
                $this->Errors[] = [
                    'row_number' => $rowNumber,
                    'name' => $name,
                    'email' => $email,
                    'message' => 'Name and email are required.'
                ];
                continue;
            }

            // Validate email format
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $this->Errors[] = [
                    'row_number' => $rowNumber,
                    'email' => $email,
                    'message' => 'Invalid email format.'
                ];
                continue;
            }

            // Intra-file duplicate email
            if (isset($seenEmails[$email])) {
                $this->Errors[] = [
                    'row_number' => $rowNumber,
                    'email' => $email,
                    'message' => "Duplicate email in file. First occurrence at row {$seenEmails[$email]}."
                ];
                continue;
            }
            $seenEmails[$email] = $rowNumber;

            // Database duplicate email
            $exists = Contact::where('email', $email)->exists();
            if ($exists) {
                $this->Errors[] = [
                    'row_number' => $rowNumber,
                    'email' => $email,
                    'message' => "Email already exists in the database."
                ];
                continue;
            }

            // Optional phone validation
            if (!empty($phone) && (!is_numeric($phone) || strlen($phone) !== 10)) {
                $this->Errors[] = [
                    'row_number' => $rowNumber,
                    'phone_number' => $phone,
                    'message' => 'Phone must be numeric and 10 digits.'
                ];
                continue;
            }

            // Date of birth validation (optional)
            $dob = $rowArray['date_of_birth'] ?? null;
            if ($dob) {
                $dob = $this->convertExcelDate($dob);
                if (!$dob) {
                    $this->Errors[] = [
                        'row_number' => $rowNumber,
                        'date_of_birth' => $rowArray['date_of_birth'],
                        'message' => 'Date of birth must be a valid YYYY-MM-DD date.'
                    ];
                    continue;
                }

                $dobCarbon = Carbon::parse($dob);
                if ($dobCarbon->gt(now()->subYears(18))) {
                    $this->Errors[] = [
                        'row_number' => $rowNumber,
                        'date_of_birth' => $dob,
                        'message' => 'Contact must be at least 18 years old.'
                    ];
                    continue;
                }
            }
        }

        Log::info("Pre-validation complete. Found " . count($this->Errors) . " issues.");
    }

    private function convertExcelDate($value): ?string
    {
        if (empty($value)) {
            return null;
        }

        if (is_string($value) && strtotime($value)) {
            return date('Y-m-d', strtotime($value));
        }

        if (is_numeric($value)) {
            $timestamp = ($value - 25569) * 86400; // Excel epoch
            return gmdate('Y-m-d', $timestamp);
        }

        $parsed = strtotime($value);
        return $parsed ? date('Y-m-d', $parsed) : null;
    }
}
