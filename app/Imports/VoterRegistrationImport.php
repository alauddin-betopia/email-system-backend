<?php

namespace App\Imports;

use App\Helper\GlobalResponse;
use App\Models\VoterRegistration;
use App\Http\Controllers\Helpers\Helper;
use App\Http\Services\VoterRegistrationService;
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

class VoterRegistrationImport implements ToCollection, WithHeadingRow, WithValidation, SkipsOnFailure
{

    use Importable;

    protected $log;
    protected $allRows = [];
    protected $Errors = [];

    public function __construct($log = null)
    {
        ini_set('memory_limit', '2048M');
        ini_set('max_execution_time', 600);
        set_time_limit(600);
        $this->log = $log;
    }

    /**
     * Process all rows at once - this is called instead of model()
     */
    public function collection(Collection $rows)
    {
        // STEP 1: Pre-validate ALL rows for duplicates before any insertion
        Log::info("Starting pre-validation for " . $rows->count() . " rows");

        $this->preValidateAllRows($rows);

        // STEP 2: If duplicates found, stop and report
        if (!empty($this->Errors)) {
            Log::error("Import failed due to duplicates", ['duplicates' => $this->Errors]);

            // Create a structured error response
            $errorResponse = [
                'type' => 'issues_found',
                'total_errors' => count($this->Errors),
                'message' => 'Import aborted',
                'errors' => $this->Errors
            ];

            throw ValidationException::withMessages([
                'import' => [$errorResponse]
            ]);
        }

        Log::info("Pre-validation passed. Starting import of " . $rows->count() . " rows");

        // STEP 3: Process all rows (no duplicates found)
        foreach ($rows as $index => $row) {
            $this->processRow($row->toArray(), $index + 2); // +2 for header and 0-based index
        }
    }

    /**
     * Pre-validate all rows for duplicates against database
     */
    private function preValidateAllRows(Collection $rows)
    {
        $seenInFile = [];
        Log::info("Pre-validating " . $rows->count() . " hello");
        foreach ($rows as $index => $row) {
            $rowArray = $row->toArray();
            $rowNumber = $index + 2; // +2 to account for header row and 0-based index
            
            Log::info("Pre-validating " . $rows->count() . " Jello");
            $firstName = strtolower(trim($rowArray['first_name'] ?? ''));
            $middleName = strtolower(trim($rowArray['middle_name'] ?? ''));
            $lastName = strtolower(trim($rowArray['last_name'] ?? ''));
            $nationalId = strtolower(trim($rowArray['national_id'] ?? ''));
            $phone = strtolower(trim($rowArray['phone'] ?? ''));

            Log::info("Pre-validating row {$rowNumber}: First Name='{$firstName}', Last Name='{$lastName}', National ID='{$nationalId}'");
            // Skip validation if essential fields are empty
            // -----------------------------
            // Required fields validation
            // -----------------------------
            if (empty($firstName) || empty($lastName) || empty($nationalId)) {
                Log::warning("Skipping row {$rowNumber}: Missing required fields. first_name='{$firstName}', last_name='{$lastName}', national_id='{$nationalId}'");
                $this->Errors[] = [
                    'row_number' => $rowNumber,
                    'first_name' => $firstName,
                    'middle_name' => $middleName,
                    'last_name' => $lastName,
                    'national_id' => $nationalId,
                    'message' => 'First name, last name, and national ID are required.',
                ];
                continue; // skip this row
            }

            // -----------------------------
            // Optional middle name
            // -----------------------------
            if (empty($middleName)) {
                Log::info("Row {$rowNumber} has empty middle name. Proceeding with duplicate check.");
            }

            // --- DATE FORMAT VALIDATION: drivers_license_expiry and date_of_birth ---
            $dateFields = [
                'drivers_license_expiry' => $rowArray['drivers_license_expiry'] ?? null,
                'date_of_birth' => $rowArray['date_of_birth'] ?? null,
            ];

            foreach ($dateFields as $field => $dateValue) {       
                
              $email = strtolower(trim($rowArray['email'] ?? ''));

                // --- EMAIL VALIDATION ---
                if (!empty($email)) {

                    // Check invalid characters (spaces, commas, semicolons, etc.)
                    if (preg_match('/\s/', $email)) {
                        $this->Errors[] = [
                            'row_number' => $rowNumber,
                            'email' => $email,
                            'message' => 'Email cannot contain spaces.',
                        ];
                        continue;
                    }

                    // Validate with PHP filter
                    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                        $this->Errors[] = [
                            'row_number' => $rowNumber,
                            'email' => $email,
                            'message' => 'Invalid email format. Must be a valid email address.',
                        ];
                        continue;
                    }

                    // Enforce stricter TLD rules (must end in 2-10 letters)
                    if (!preg_match('/^[A-Z0-9._%+-]+@[A-Z0-9.-]+\.[A-Z]{2,10}$/i', $email)) {
                        $this->Errors[] = [
                            'row_number' => $rowNumber,
                            'email' => $email,
                            'message' => 'Invalid email domain or TLD.',
                        ];
                        continue;
                    }
                }


                // Allow empty or null values to pass
                if ($dateValue === null || $dateValue === '') {
                    continue;
                }

                Log::info("Validating date field {$field} for row {$rowNumber}: '{$dateValue}'");
                // If value is numeric, it's likely an Excel serial number or number (invalid)
                if (is_numeric($dateValue)) {
                    $this->Errors[] = [
                        'row_number' => $rowNumber,
                        'first_name' => $firstName,
                        'last_name' => $lastName,
                        $field => $dateValue,
                        'message' => ucfirst(str_replace('_', ' ', $field)) . ' must be a valid date string in YYYY-MM-DD format, not a number.',
                    ];
                    Log::warning("Skipping row {$rowNumber} due to numeric value for {$field}: '{$dateValue}'");
                    continue 2;
                }

                // Only accept YYYY-MM-DD
                if (!preg_match('/^\\d{4}-\\d{2}-\\d{2}$/', $dateValue)) {
                    $this->Errors[] = [
                        'row_number' => $rowNumber,
                        'first_name' => $firstName,
                        'last_name' => $lastName,
                        $field => $dateValue,
                        'message' => ucfirst(str_replace('_', ' ', $field)) . ' must be in YYYY-MM-DD format (e.g., 2025-12-31).',
                    ];
                    Log::warning("Skipping row {$rowNumber} due to invalid date format for {$field}: '{$dateValue}'");
                    continue 2;
                }

                try {
                    $parsedDate = Carbon::parse($dateValue)->startOfDay();
                    $today = now()->startOfDay();

                    // Driver's License Expiry cannot be past
                    if ($field === 'drivers_license_expiry' && $parsedDate->lt($today)) {
                        $this->Errors[] = [
                            'row_number' => $rowNumber,
                            'first_name' => $firstName,
                            'last_name' => $lastName,
                            $field => $dateValue,
                            'message' => 'Driver\'s license expiry date cannot be in the past.',
                        ];
                        Log::warning("Skipping row {$rowNumber} due to expired driver's license date: '{$dateValue}'");
                        continue 2;
                    }

                    // Date of Birth cannot be future and must be at least 18 years old
                    if ($field === 'date_of_birth') {
                        $minBirthDate = $today->copy()->subYears(18);

                        if ($parsedDate->gt($today)) {
                            $this->Errors[] = [
                                'row_number' => $rowNumber,
                                'first_name' => $firstName,
                                'last_name' => $lastName,
                                $field => $dateValue,
                                'message' => 'Date of birth cannot be a future date.',
                            ];
                            Log::warning("Skipping row {$rowNumber} due to future date of birth: '{$dateValue}'");
                            continue 2;
                        }

                        if ($parsedDate->gt($minBirthDate)) {
                            $this->Errors[] = [
                                'row_number' => $rowNumber,
                                'first_name' => $firstName,
                                'last_name' => $lastName,
                                $field => $dateValue,
                                'message' => 'Voter must be at least 18 years old.',
                            ];
                            Log::warning("Skipping row {$rowNumber} due to age below 18 years: '{$dateValue}'");
                            continue 2;
                        }
                    }
                } catch (\Exception $e) {
                    $this->Errors[] = [
                        'row_number' => $rowNumber,
                        'first_name' => $firstName,
                        'last_name' => $lastName,
                        $field => $dateValue,
                        'message' => 'Invalid or unparsable date for ' . str_replace('_', ' ', $field) . '.',
                    ];
                    Log::warning("Skipping row {$rowNumber} due to unparsable {$field}: '{$dateValue}'");
                    continue 2;
                }
            }

            
            // --- INTRA-FILE DUPLICATE CHECK ---
            // $uniqueKey = "{$firstName}|{$lastName}|{$nationalId}";
            // if (isset($seenInFile[$uniqueKey])) {
            //     $existingRow = $seenInFile[$uniqueKey];
            //     $this->Errors[] = [
            //         'row_number' => $rowNumber,
            //         'first_name' => $firstName,
            //         'last_name' => $lastName,
            //         'national_id' => $nationalId,
            //         'message' => "Duplicate entry found within the same file. First occurred at row {$existingRow}.",
            //     ];
            //     Log::warning("Intra-file duplicate found: row {$rowNumber} matches row {$existingRow} ({$firstName} {$lastName}, ID: {$nationalId})");
            //     continue;
            // } else {
            //     $seenInFile[$uniqueKey] = $rowNumber;
            // }

            // -----------------------------
            // INTRA-FILE DUPLICATE CHECK
            // -----------------------------
            $uniqueKey = "{$firstName}|{$middleName}|{$lastName}|{$nationalId}";
            if (isset($seenInFile[$uniqueKey])) {
                $existingRow = $seenInFile[$uniqueKey];
                $this->Errors[] = [
                    'row_number' => $rowNumber,
                    'first_name' => $firstName,
                    'middle_name' => $middleName,
                    'last_name' => $lastName,
                    'national_id' => $nationalId,
                    'message' => "Duplicate entry in file. First occurrence at row {$existingRow}.",
                ];
                continue;
            }
            $seenInFile[$uniqueKey] = $rowNumber;

            
            Log::info("Checking row {$rowNumber}: {$firstName} {$lastName} (ID: {$nationalId})");

            // --- FIRST VALIDATION CHECK: Phone format (must be a 10-digit string if present) ---
            if ($phone === null || !is_numeric($phone) || strlen($phone) !== 10) {
                $originalphoneValue = $rowArray['phone'] ?? '';
                $this->Errors[] = [
                    'row_number' => $rowNumber,
                    'first_name' => $firstName,
                    'last_name' => $lastName,
                    'phone' => $originalphoneValue,
                    'message' => 'Phone must be numeric and 10 digits.',                ];
                Log::warning("Skipping row {$rowNumber} due to invalid phone format: '{$originalphoneValue}'");
                continue;
            }

            // --- FIRST VALIDATION CHECK: National ID format (must be a 5-digit string if present) ---
            if ($nationalId === null || strlen($nationalId) !== 5 || !ctype_digit($nationalId)) {
                $originalNationalIdValue = $rowArray['national_id'] ?? '';
                $this->Errors[] = [
                    'row_number' => $rowNumber,
                    'first_name' => $firstName,
                    'last_name' => $lastName,
                    'national_id' => $originalNationalIdValue,
                    'message' => 'ID must be exactly 5 digits. Invalid format or length detected.',
                ];
                Log::warning("Skipping row {$rowNumber} due to invalid ID format: '{$originalNationalIdValue}'");
                continue;
            }

            // --- DRIVERS LICENSE NUMBER: must be exactly 5 digits ---
            $driversLicenseNumber = $rowArray['drivers_license_number'] ?? null;
            if (!empty($driversLicenseNumber) && (!ctype_digit($driversLicenseNumber) || strlen($driversLicenseNumber) !== 5)) {
                $this->Errors[] = [
                    'row_number' => $rowNumber,
                    'first_name' => $firstName,
                    'last_name' => $lastName,
                    'drivers_license_number' => $driversLicenseNumber,
                    'message' => 'Driver\'s license number must be exactly 5 digits.',
                ];
                Log::warning("Skipping row {$rowNumber} due to invalid driver\'s license number: '{$driversLicenseNumber}'");
                continue;
            }

            // --- DATE FORMAT VALIDATION: drivers_license_expiry and date_of_birth ---
            $dateFields = [
                'drivers_license_expiry' => $rowArray['drivers_license_expiry'] ?? null,
                'date_of_birth' => $rowArray['date_of_birth'] ?? null,
            ];
            foreach ($dateFields as $field => $dateValue) {
                // Allow empty or null values to pass
                if ($dateValue === null || $dateValue === '') {
                    continue;
                }
                // If value is numeric, it's likely an Excel date serial number or a number, which is not allowed
                if (is_numeric($dateValue)) {
                    $this->Errors[] = [
                        'row_number' => $rowNumber,
                        'first_name' => $firstName,
                        'last_name' => $lastName,
                        $field => $dateValue,
                        'message' => ucfirst(str_replace('_', ' ', $field)) . ' must be a valid date string in YYYY-MM-DD format, not a number.',
                    ];
                    Log::warning("Skipping row {$rowNumber} due to numeric value for {$field}: '{$dateValue}'");
                    continue 2; // Skip to next row
                }
                // Accept only YYYY-MM-DD format for non-empty, non-numeric values
                if (!preg_match('/^\\d{4}-\\d{2}-\\d{2}$/', $dateValue)) {
                    $this->Errors[] = [
                        'row_number' => $rowNumber,
                        'first_name' => $firstName,
                        'last_name' => $lastName,
                        $field => $dateValue,
                        'message' => ucfirst(str_replace('_', ' ', $field)) . ' must be in YYYY-MM-DD format (e.g., 2025-12-31).',
                    ];
                    Log::warning("Skipping row {$rowNumber} due to invalid date format for {$field}: '{$dateValue}'");
                    continue 2; // Skip to next row
                }
            }

            Log::info("Checking row {$rowNumber}: {$firstName} {$lastName} (ID: {$nationalId})");

          
          
        //     // Check if voter already exists in database
        //     $exists = VoterRegistration::where(DB::raw('LOWER(first_name)'), $firstName)
        //         ->where(DB::raw('LOWER(last_name)'), $lastName)
        //         ->where(DB::raw('LOWER(national_id)'), $nationalId)
        //         ->whereNull('deleted_at')
        //         ->exists();

        //     Log::info("Existence check for row {$rowNumber}: " . ($exists ? 'FOUND duplicate' : 'No duplicate'));

        //     if ($exists) {
        //         Log::warning("Duplicate found at row {$rowNumber}: {$firstName} {$lastName} (ID: {$nationalId})");

        //         // Retrieve the matching voter to check payment status
        //         $voter = VoterRegistration::where(DB::raw('LOWER(first_name)'), $firstName)
        //             ->where(DB::raw('LOWER(last_name)'), $lastName)
        //             ->where(DB::raw('LOWER(national_id)'), $nationalId)
        //             ->whereNull('deleted_at')
        //             ->first();

        //         $message = 'A voter with this combination of first name, last name, and ID already exists.';

        //         if ($voter) {
        //             $paymentExists = PaymentTransaction::where('voter_registration_id', $voter->id)->exists();

        //             if ($paymentExists) {
        //                 $message .= '';
        //             } else {
        //                 $message .= '';
        //             }
        //         }

        //         $this->Errors[] = [
        //             'row_number' => $rowNumber,
        //             'first_name' => $firstName,
        //             'last_name' => $lastName,
        //             'national_id' => $nationalId,
        //             'message' => $message,
        //         ];
        //     }

            
        // }

        // Log::info("Pre-validation complete. Found " . count($this->Errors) . " duplicates");

            // -----------------------------
            // DATABASE DUPLICATE CHECK (Fuzzy + middle name)
            // -----------------------------
            try {
                $service = new VoterRegistrationService();

                $checkRequest = new \Illuminate\Http\Request([
                    'first_name' => $rowArray['first_name'] ?? null,
                    'middle_name' => $rowArray['middle_name'] ?? null,
                    'last_name' => $rowArray['last_name'] ?? null,
                    'national_id' => $rowArray['national_id'] ?? null,
                ]);

                Log::info('$checkRequest '. $checkRequest);

                $dupResult = $service->checkCompositeDuplicate($checkRequest);

                if (is_array($dupResult) && ($dupResult['exists'] ?? false) === true) {
                    $this->Errors[] = [
                        'row_number' => $rowNumber,
                        'first_name' => $firstName,
                        'middle_name' => $middleName,
                        'last_name' => $lastName,
                        'national_id' => $nationalId,
                        'payment_status' => $dupResult['payment_status'] ?? null,
                        'message' => $dupResult['message'] ?? 'Duplicate found.',
                    ];
                    continue;
                }
            } catch (\Exception $e) {
                Log::error('Error running composite duplicate check: ' . $e->getMessage());
                $this->Errors[] = [
                    'row_number' => $rowNumber,
                    'first_name' => $firstName,
                    'middle_name' => $middleName,
                    'last_name' => $lastName,
                    'national_id' => $nationalId,
                    'message' => 'Internal error during duplicate check.',
                ];
                continue;
            }
        }

        Log::info("Pre-validation complete. Found " . count($this->Errors) . " duplicates/errors.");

        
    }

    /**
     * Process a single row (called only if pre-validation passes)
     */
    private function processRow(array $row, int $rowNumber)
    {
        try {
            DB::transaction(function () use ($row, $rowNumber) {
                $dob = $this->convertExcelDate($row['date_of_birth'] ?? null);
                $expiry = $this->convertExcelDate($row['drivers_license_expiry'] ?? null);

                // // Lookup Membership Type ID by Name
                $membershipType = MembershipType::where('name', $row['membership_type_name'] ?? '')->first();
                // $panel = Panel::where('name', $row['panel_name'] ?? '')->first();

                if (!$membershipType) {
                    throw new \Exception("Invalid membership type or panel name for voter: " . ($row['first_name'] ?? 'Unknown'));
                }

                $is18OrAboveFinalValue = (bool)($row['is_18_or_above'] ?? false);
                if ($dob) {
                    $is18OrAboveFinalValue = $this->is18OrAbove($dob);
                }

                $preparedData = $this->prepareForValidation($row);
                $gender = $preparedData['gender'] ?? null;

                $voterRegistration = new VoterRegistration([
                    'uuid' => Str::uuid(),
                    'first_name' => $row['first_name'] ?? null,
                    'middle_name' => $row['middle_name'] ?? null,
                    'last_name' => $row['last_name'] ?? null,
                    'email' => $row['email'] ?? null,
                    'phone' => $row['phone'] ?? null,
                    'gender' => $gender,
                    'address' => $row['address'] ?? null,
                    'national_id' => $row['national_id'] ?? null,
                    'drivers_license_number' => $row['drivers_license_number'] ?? null,
                    'drivers_license_expiry' => $expiry,
                    'date_of_birth' => $dob,
                    'membership_type_id' => $membershipType->id,
                    'acknowledged_status' => true,
                    'panel_id' => auth()->user()->panel_id ?? null,
                    'created_by' => auth()->user() ? auth()->user()->id : null, 
                    // 'payment_received' => true,
                    // 'payment_date' => $row['payment_date'] ?? null,
                    // 'payment_receipt_number' => $row['payment_receipt_number'] ?? null,
                    'status' => $preparedData['status'] ?? 'registered',
                    'is_18_or_above' => $is18OrAboveFinalValue,
                    // 'old_data' => true
                ]);

                $voterRegistration->save();

                // Generate formatted ID
                $voterRegistration->code = Helper::generateFormattedID(
                    strtoupper('MEM'),
                    $voterRegistration->id
                );

                // Generate voter ID
                // $voterRegistration->voter_id_generated = Helper::generateVoterId($voterRegistration);
                $voterRegistration->voter_id_generated = null;
                
                $voterRegistration->save();



                /**
                 * --- PAYMENT RECEIPT & DATE HANDLING ---
                 */
                // if (!empty($row['payment_receipt_number'])) {
                //     // Use the provided receipt number
                //     $receiptNumber = $row['payment_receipt_number'];
                // } else {
                //     // Generate a new one if missing
                //     $voterService = new VoterRegistrationService();
                //     $receiptNumber = $voterService->generateReceiptNumber();
                // }

                // if (!empty($row['payment_date'])) {
                //     // Convert Excel date if provided
                //     $paymentDate = $this->convertExcelDate($row['payment_date']);
                // } else {
                //     // Default to current timestamp
                //     $paymentDate = now();
                // }

                // Save payment info to voter
                // $voterRegistration->payment_receipt_number = $receiptNumber;
                // $voterRegistration->payment_date = $paymentDate;
                // $voterRegistration->save();

                // Insert payment transaction
                // PaymentTransaction::create([
                //     'voter_registration_id' => $voterRegistration->id,
                //     'amount' => isset($membershipType) && $membershipType ? $membershipType->fee : 0,
                //     'status' => 'success',
                //     'transaction_reference' => $receiptNumber,
                //     'payment_method_id' => 1, // CASH
                //     // 'payment_date' => $paymentDate,
                //     'notes' => 'Imported via bulk voter import',
                //     'provider_response' => json_encode(array('source' => 'excel_import')),
                // ]);
                

                if ($this->log) {
                    $this->log->increment('success_count');
                }

                // Record successful import
                activity('voter-import')
                    ->causedBy(Auth::user())
                    ->performedOn($voterRegistration)
                    ->withProperties([
                        'status' => 'success',
                        // 'panel' => $panel->name,
                        'membership_type' => $membershipType->name,
                        'voter' => $row,
                        'row_number' => $rowNumber,
                    ])
                    ->log("✅ Imported voter: {$voterRegistration->first_name} {$voterRegistration->last_name}");

                Log::info("Successfully imported row {$rowNumber}: {$voterRegistration->first_name} {$voterRegistration->last_name}");
            });
        } catch (\Exception $e) {
            Log::error("Failed to import row {$rowNumber}: " . $e->getMessage());
            $this->recordFailure($row, $e->getMessage(), $rowNumber);
        }
    }

    /**
     * Handle Validation Failures (from SkipsOnFailure)
     */
    public function onFailure(Failure ...$failures)
    {
        foreach ($failures as $failure) {
            $errorMessages = implode(', ', $failure->errors());
            $this->recordFailure($failure->values(), $errorMessages);
        }
    }

    /**
     * Centralized failure recorder (for validation + runtime)
     */
    private function recordFailure(array $row, string $message): void
    {
        if ($this->log) {
            $errors = $this->log->errors ?? [];
            $errors[] = ['row' => $row, 'error' => $message];
            $this->log->errors = $errors;
            $this->log->increment('failure_count');
            $this->log->save();
        }

        activity('voter-import')
            ->causedBy(Auth::user())
            ->withProperties([
                'status' => 'failed',
                'error' => $message,
                'row_data' => $row,
            ])
            ->log("❌ Import failed for voter: " . ($row['first_name'] ?? 'Unknown') . " — $message");
    }

    private function convertExcelDate($value): ?string
    {
        if (empty($value)) {
            return null;
        }

        // Check if the value is already a formatted date string
        if (is_string($value) && (bool)strtotime($value)) {
            return date('Y-m-d', strtotime($value));
        }

        if (is_numeric($value)) {
            // Excel's date epoch starts from 1899-12-30
            // Subtract 25569 days for Windows Excel dates (from 1900-01-01)
            $timestamp = ($value - 25569) * 86400;
            return gmdate('Y-m-d', $timestamp);
        }

        // Fallback for other string formats that strtotime might understand
        $parsed = strtotime($value);
        return $parsed ? date('Y-m-d', $parsed) : null;
    }

    private function is18OrAbove($dateOfBirthString): bool
    {
        if (empty($dateOfBirthString)) {
            return false;
        }

        try {
            $dob = new DateTime($dateOfBirthString);
            $now = new DateTime('now');
            $age = $dob->diff($now)->y;
            return $age >= 18;
        } catch (\Exception $e) {
            return false;
        }
    }

    public function prepareForValidation($data)
    {
        // Normalize gender
        if (isset($data['gender'])) {
            $data['gender'] = strtolower(trim($data['gender']));
            if (!in_array($data['gender'], ['male', 'female', 'other', 'prefer_not_to_say'])) {
                $data['gender'] = null;
            }
        }

        // Handle status
        if (isset($data['status'])) {
            if (is_array($data['status'])) {
                $data['status'] = $data['status'][0] ?? null;
            }

            $status = strtolower(trim((string) $data['status']));

            if (in_array($status, ['registered'])) {
                $data['status'] = 'registered';
            } elseif (in_array($status, ['disputed'])) {
                $data['status'] = 'disputed';
            } elseif (in_array($status, ['rejected'])) {
                $data['status'] = 'rejected';
            } else {
                $data['status'] = null;
            }
        }

        // Convert Excel numeric date formats BEFORE validation
        foreach (['date_of_birth', 'drivers_license_expiry'] as $field) {
            if (isset($data[$field]) && is_numeric($data[$field])) {
                $timestamp = ($data[$field] - 25569) * 86400;
                $data[$field] = gmdate('Y-m-d', $timestamp);
            }
        }

        // Normalize is_18_or_above column
        if (isset($data['is_18_or_above'])) {
            if (is_array($data['is_18_or_above'])) {
                $data['is_18_or_above'] = $data['is_18_or_above'][0] ?? null;
            }

            $val = strtolower(trim((string)$data['is_18_or_above']));

            if (in_array($val, ['1', 'true', 'yes'], true)) {
                $data['is_18_or_above'] = true;
            } elseif (in_array($val, ['0', 'false', 'no'], true)) {
                $data['is_18_or_above'] = false;
            } else {
                $data['is_18_or_above'] = false;
            }
        }

        return $data;
    }

    public function rules(): array
    {
        return [
            'first_name' => 'nullable|string|max:255',
            'middle_name' => 'nullable|string|max:255',
            'last_name'  => 'nullable|string|max:255',
            // 'email'      => 'required|email',
            'phone'      => 'nullable|max:20',
            'gender' => [
                'nullable',
                Rule::in(['male', 'female', 'other', 'prefer_not_to_say']),
            ],
            'status'     => [
                'nullable',
                Rule::in(['registered', 'disputed', 'rejected']),
            ],
            // 'date_of_birth' => 'nullable|date',
            'is_18_or_above' => [
                'required_without:date_of_birth',
                'boolean',
            ],
            'national_id' => 'nullable|max:50',
            // 'drivers_license_number' => 'nullable|string|max:50',
            // 'drivers_license_expiry' => 'nullable|date|after_or_equal:today',
            'address'   => 'nullable|string',
            'membership_type_name' => [
                'required',
                Rule::exists('membership_types', 'name')
            ],
            // 'panel_name' => [
            //     'nullable',
            //     // Rule::exists('panels', 'name')
            // ],
        ];
    }

    public function customValidationMessages()
    {
        return [
            'email.unique' => 'The email :input is already registered.',
            'national_id.unique' => 'The national ID :input is already registered.',
            'drivers_license_number.unique' => 'The driver\'s license number :input is already registered.',
            'date_of_birth.date' => 'The date of birth must be a valid date.',
            'drivers_license_expiry.after_or_equal' => 'The driver\'s license expiry must be a date after or equal to today.',
            'status.in' => 'The status must be one of: registered, disputed, rejected.',
            'gender.in' => 'The gender must be one of: male, female, other, prefer_not_to_say.',
            'membership_type_name.exists' =>
                "The provided membership type name does not exist. Please ensure the name exactly matches one from the system (spelling, spaces, and capitalization).",
            "is_18_or_above.required_without" => "The 'is 18 or above' field is required when date of birth is not present.",
            // 'panel_name.exists' =>
            //     "The provided panel name does not exist. Please ensure the panel name exactly matches one from the system.",
        ];
    }

    public function chunkSize(): int
    {
        return 500;
    }
}
