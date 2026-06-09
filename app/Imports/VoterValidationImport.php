<?php

namespace App\Imports;

use Illuminate\Support\Facades\Validator;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Illuminate\Support\Collection;
use Illuminate\Validation\Rule;
use App\Models\MembershipType;
use App\Models\Panel;
use App\Models\PaymentTransaction;
use App\Models\VoterRegistration;
use DateTime;
use Illuminate\Support\Facades\Log;
use DB;


class VoterValidationImport implements ToCollection, WithHeadingRow
{
    public array $errors = [];

    public function collection(Collection $rows)
    {
        foreach ($rows as $index => $row) {
            $rowNumber = $index + 2; // because heading row = 1

            // ✅ Convert to array & normalize
            $data = $this->normalizeRow($row->toArray());

            // ✅ Run validator
            $validator = Validator::make($data, [
                'first_name' => 'required|string|max:255',
                'middle_name' => 'nullable|string|max:255',
                'last_name'  => 'required|string|max:255',
                'email'      => 'required|email',
                'phone'      => 'nullable|max:20',
                'gender' => [
                    'nullable',
                    Rule::in(['male', 'female', 'other', 'prefer_not_to_say']),
                ],
                'status' => [
                    'nullable',
                    // Rule::in(['pending', 'approved', 'disputed']),
                    Rule::in(['registered', 'disputed', 'rejected']),
                ],
                'date_of_birth' => 'nullable|date',
                'is_18_or_above' => [
                    'required_without:date_of_birth',
                    'boolean',
                ],
                // 'national_id' => 'nullable|max:50|unique:voter_registrations,national_id',
                'drivers_license_number' => 'nullable|string|max:50',
                'drivers_license_expiry' => 'nullable|date|after_or_equal:today',
                'address' => 'nullable|string',
                'membership_type_name' => [
                    'required',
                    // Rule::exists('membership_types', 'name')
                ],
                'panel_name' => [
                    'required',
                    Rule::exists('panels', 'name')
                ],
            ]);

            if ($validator->fails()) {
                $this->errors[] = [
                    'row' => $rowNumber,
                    'errors' => $validator->errors()->all(),
                    'values' => $data,
                ];
            }
        }
    }

    public function getCompositeVoterUniqueValidationClosure(array $rowData): \Closure
    {
        return function ($attribute, $value, $fail) use ($rowData) {
            try {
                $firstName = strtolower(trim($rowData['first_name'] ?? ''));
                $lastName = strtolower(trim($rowData['last_name'] ?? ''));
                $nationalId = strtolower(trim($value ?? '')); // Use $value for 'national_id'

                if (empty($firstName) || empty($lastName) || empty($nationalId)) {
                    return;
                }

                $exists = VoterRegistration::where(DB::raw('LOWER(first_name)'), $firstName)
                    ->where(DB::raw('LOWER(last_name)'), $lastName)
                    ->where(DB::raw('LOWER(national_id)'), $nationalId)
                    ->whereNull('deleted_at')
                    ->exists();

                if ($exists) {
                    // Retrieve the matching voter to check payment transactions
                    $voter = VoterRegistration::where(DB::raw('LOWER(first_name)'), $firstName)
                        ->where(DB::raw('LOWER(last_name)'), $lastName)
                        ->where(DB::raw('LOWER(national_id)'), $nationalId)
                        ->whereNull('deleted_at')
                        ->first();

                    $message = 'A voter with this combination of first name, last name, and national ID already exists. '; // Base message

                    if ($voter) {
                        $paymentExists = PaymentTransaction::where('voter_registration_id', $voter->id)->exists();

                        if ($paymentExists) {
                            $message .= 'Registration complete but payment is pending. Thank you.';
                        } else {
                            $message .= 'Member Exists. Payment not yet done. Thank you.';
                        }
                    } else {
                        // Fallback if for some reason the record can't be fetched despite exists() returning true
                        $message .= 'Unable to retrieve further details for existing member.';
                    }

                    $fail($message); // This is where the custom message is triggered
                }
            } catch (\Exception $e) {
                Log::error('Composite duplicate check error during import: ' . $e->getMessage(), [
                    'trace' => $e->getTraceAsString(),
                    'rowData' => $rowData,
                ]);
                $fail('An internal server error occurred during duplicate check for this record.');
            }
        };
    }


    /**
     * Normalize and preprocess Excel row
     */
    private function normalizeRow(array $data): array
    {
        // ✅ Normalize gender
        if (!empty($data['gender'])) {
            $gender = strtolower(trim($data['gender']));
            $map = [
                'm' => 'male',
                'male' => 'male',
                'f' => 'female',
                'female' => 'female',
                'o' => 'other',
                'other' => 'other',
                'prefer_not_to_say' => 'prefer_not_to_say'
            ];
            $data['gender'] = $map[$gender] ?? null;
        }

        // // ✅ Normalize status
        // if (!empty($data['status'])) {
        //     $status = strtolower(trim($data['status']));
        //     $map = [
        //         'pending' => 'pending',
        //         'approved' => 'approved',
        //         'disputed' => 'disputed',
        //     ];
        //     $data['status'] = $map[$status] ?? null;
        // }


        // ✅ Normalize status
        if (!empty($data['status'])) {
            $status = strtolower(trim($data['status']));

            // Map of allowed statuses
            $map = [
                'registered' => 'registered',
                'disputed'   => 'disputed',
                'rejected'   => 'rejected',
            ];

            // Normalize or nullify invalid ones
            $data['status'] = $map[$status] ?? null;
        }


        // ✅ Convert Excel serial numbers or date strings
        foreach (['date_of_birth', 'drivers_license_expiry'] as $field) {
            if (!empty($data[$field])) {
                if (is_numeric($data[$field])) {
                    $timestamp = ($data[$field] - 25569) * 86400;
                    $data[$field] = gmdate('Y-m-d', $timestamp);
                } else {
                    $parsed = strtotime($data[$field]);
                    $data[$field] = $parsed ? date('Y-m-d', $parsed) : null;
                }
            }
        }

        // ✅ Normalize "is_18_or_above"
        if (isset($data['is_18_or_above'])) {
            $val = strtolower(trim((string) $data['is_18_or_above']));
            $data['is_18_or_above'] = in_array($val, ['1', 'true', 'yes'], true);
        }

        return $data;
    }
// }

    private function mapRow($headers, $row)
    {
        $mapped = [];
        foreach ($headers as $i => $header) {
            $mapped[strtolower(trim($header))] = $row[$i] ?? null;
        }
        return $mapped;
    }


    public function collection1(Collection $rows)
    {
        $headingRow = $rows->first();
        $dataRows = $rows->skip(1);

        foreach ($dataRows as $index => $row) {
            $rowData = $this->mapRow($headingRow, $row);

            // // Preprocess
            // $rowData['date_of_birth'] = $this->convertExcelDate($rowData['date_of_birth'] ?? null);
            // $rowData['drivers_license_expiry'] = $this->convertExcelDate($rowData['drivers_license_expiry'] ?? null);
            // $rowData['gender'] = $this->prepareForValidation($rowData['gender'] ?? null);

            // $membershipType = MembershipType::where('name', $rowData['membership_type_name'] ?? '')->first();
            // $panel = Panel::where('name', $rowData['panel_name'] ?? '')->first();

            // if (!$membershipType || !$panel) {
            //     $this->errors[] = [
            //         'row' => $index + 2,
            //         'errors' => ['Invalid membership type or panel name.'],
            //         'values' => $rowData
            //     ];
            //     continue;
            // }

            // // Dynamic value based on DOB
            // $is18OrAboveFinalValue = (bool)($rowData['is_18_or_above'] ?? false);
            // if ($rowData['date_of_birth']) {
            //     $is18OrAboveFinalValue = $this->is18OrAbove($rowData['date_of_birth']);
            // }

            // $rowData['is_18_or_above'] = $is18OrAboveFinalValue;


            $dob = $this->convertExcelDate($row['date_of_birth'] ?? null);
            $expiry = $this->convertExcelDate($row['drivers_license_expiry'] ?? null);

            // Lookup Membership Type ID by Name
            $membershipType = MembershipType::where('name', $row['membership_type_name'] ?? '')->first();
            $panel = Panel::where('name', $row['panel_name'] ?? '')->first();

            if (!$membershipType || !$panel) {
                throw new \Exception("Invalid membership type or panel name for voter: " . ($row['first_name'] ?? 'Unknown'));
            }

            $is18OrAboveFinalValue = (bool)($row['is_18_or_above'] ?? false);
            if ($dob) {
                $is18OrAboveFinalValue = $this->is18OrAbove($dob);
            }

            $gender = $this->prepareForValidation($row['gender'] ?? null);
            
            // Validation rules
            $validator = Validator::make($row->toArray(), [
                'first_name' => 'required|string|max:255',
                'middle_name' => 'nullable|string|max:255',
                'last_name'  => 'required|string|max:255',
                'email'      => 'required|email|unique:voter_registrations,email',
                'phone'      => 'nullable|max:20',
                'gender' => [
                    'nullable',
                    Rule::in(['male', 'female', 'other', 'prefer_not_to_say']),
                ],
                'status'     => [
                    'nullable',
                    // Rule::in(['pending', 'approved', 'disputed']),
                    Rule::in(['registered', 'disputed', 'rejected']),
                ],
                'date_of_birth' => 'nullable|date',
                'is_18_or_above' => [
                    'required_without:date_of_birth',
                    'boolean',
                ],
                'national_id' => 'nullable|max:50|unique:voter_registrations,national_id',
                'drivers_license_number' => 'nullable|string|max:50|unique:voter_registrations,drivers_license_number',
                'drivers_license_expiry' => 'nullable|date|after_or_equal:today',
                'address'   => 'nullable|string',
                'membership_type_name' => [
                    'required',
                    Rule::exists('membership_types', 'name')
                ],
                'panel_name' => [
                    'required',
                    Rule::exists('panels', 'name')
                ],
            ]);


            if ($validator->fails()) {
                $this->errors[] = [
                    'row' => $index + 2,
                    'errors' => $validator->errors()->all(),
                    'values' => $rowData
                ];
            }
        }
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
            // Excel's date epoch starts from 1899-12-30. PHP's strtotime is more flexible.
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
            // Log the error or handle invalid date strings gracefully
            return false;
        }
    }

    public function prepareForValidation($data)
    {
        // Normalize gender
        if (isset($data['gender'])) {
            $data['gender'] = strtolower(trim($data['gender']));
            if (!in_array($data['gender'], ['male', 'female', 'other', 'prefer_not_to_say'])) {
                $data['gender'] = null; // Set to null if invalid, so validation fails
            }
        }

        // // Handle status
        // if (isset($data['status'])) {
        //     if (is_array($data['status'])) {
        //         $data['status'] = $data['status'][0] ?? null;
        //     }
        //     $status = strtolower(trim((string)$data['status']));

        //     if (in_array($status, ['pending'])) {
        //         $data['status'] = 'pending';
        //     } elseif (in_array($status, ['approved'])) {
        //         $data['status'] = 'approved';
        //     } elseif (in_array($status, ['disputed'])) {
        //         $data['status'] = 'disputed';
        //     } else {
        //         $data['status'] = null; // Set to null if invalid
        //     }
        // }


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
                $data['status'] = null; // Set to null if invalid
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
            // If it's an array, take the first value
            if (is_array($data['is_18_or_above'])) {
                $data['is_18_or_above'] = $data['is_18_or_above'][0] ?? null;
            }

            // Normalize string
            $val = strtolower(trim((string)$data['is_18_or_above']));

            // Explicitly handle true/false values
            if (in_array($val, ['1', 'true', 'yes'], true)) {
                $data['is_18_or_above'] = true;
            } elseif (in_array($val, ['0', 'false', 'no'], true)) {
                $data['is_18_or_above'] = false;
            } else {
                // For any other unexpected values, treat as false or null based on desired strictness
                // Setting to false here to align with scenarios where it's explicitly "no" or invalid.
                $data['is_18_or_above'] = false;
            }
        }

        return $data;
    }

}