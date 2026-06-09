<?php

namespace App\Http\Services;

use App\Http\Enums\SystemMessages;
use App\Http\Requests\BatchImportDetailRequest;
use App\Http\Responses\BatchImportDetailResponseHandler;
use App\Models\BatchImportDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Helpers\Helper;
use Illuminate\Support\Str;

class BatchImportDetailService
{
    public function create(BatchImportDetailRequest $request)
    {
        try {
            DB::beginTransaction();

            $batchImportDetail = new BatchImportDetail();
            $batchImportDetail->uuid = (string) Str::uuid();
            $batchImportDetail->batch_import_id = $request->batch_import_id ?? null;
            $batchImportDetail->first_name = $request->first_name ?? null;
            $batchImportDetail->middle_name = $request->middle_name ?? null;
            $batchImportDetail->last_name = $request->last_name ?? null;
            $batchImportDetail->email = $request->email ?? null;
            $batchImportDetail->phone = $request->phone ?? null;
            $batchImportDetail->gender = $request->gender ?? null;
            $batchImportDetail->address = $request->address ?? null;
            $batchImportDetail->national_id = $request->national_id ?? null;
            $batchImportDetail->drivers_license_expiry = $request->drivers_license_expiry ?? null;
            $batchImportDetail->date_of_birth = $request->date_of_birth ?? null;
            $batchImportDetail->is_18_or_above = $request->is_18_or_above ?? null;
            $batchImportDetail->membership_type_name = $request->membership_type_name ?? null;
            $batchImportDetail->upload_status = $request->upload_status ?? null;
            $batchImportDetail->duplicate_status = $request->duplicate_status ?? null;
            $batchImportDetail->validation_errors = $request->validation_errors ?? null;
            $batchImportDetail->raw_data = $request->raw_data ?? null;
            $batchImportDetail->created_by = $request->created_by ?? null;
            $batchImportDetail->updated_by = $request->updated_by ?? null;
            $batchImportDetail->save();

            // Example custom ID generation
            $batchImportDetail->code = Helper::generateFormattedID(strtoupper(substr('BatchImportDetail', 0, 4)), $batchImportDetail->id);
            $batchImportDetail->save();

            DB::commit();
            return BatchImportDetailResponseHandler::sendCreatedResponse($batchImportDetail);
        } catch (\Exception $e) {
            \Log::error('BatchImportDetail creation error: ' . $e->getMessage());
            return response()->json(['message' => 'An error occurred', 'error' => $e->getMessage()], 500);
        }
    }

    public function index(Request $request)
    {
        try {
            $perPage = $request->get('per_page', 10);
            $search = $request->get('search', '');

            $data = BatchImportDetail::when($search, function ($query, $search) {
                return $query->where('name', 'ILIKE', "%{$search}%")
                    ->orWhere('remarks', 'ILIKE', "%{$search}%")
                    ->orWhere('code', 'ILIKE', "%{$search}%");
            })->paginate($perPage);

            return BatchImportDetailResponseHandler::sendFetchedResponse($data);
        } catch (\Exception $e) {
            return BatchImportDetailResponseHandler::sendErrorResponse('An error occurred');
        }
    }

    public function show($id)
    {
        try {
            $batchImportDetail = BatchImportDetail::find($id);
            if (!$batchImportDetail) {
                return BatchImportDetailResponseHandler::sendErrorResponse('BatchImportDetail not found');
            }
            return BatchImportDetailResponseHandler::sendFetchedResponse($batchImportDetail);
        } catch (\Exception $e) {
            return BatchImportDetailResponseHandler::sendErrorResponse('An error occurred');
        }
    }

    // public function update(BatchImportDetailRequest $request, $id)
    // {
    //     try {
    //         $batchImportDetail = BatchImportDetail::find($id);
    //         if (!$batchImportDetail) {
    //             return BatchImportDetailResponseHandler::sendErrorResponse('BatchImportDetail not found');
    //         }
    //         $batchImportDetail->batch_import_id = $request->batch_import_id ?? $batchImportDetail->batch_import_id;
    //         $batchImportDetail->first_name = $request->first_name ?? $batchImportDetail->first_name;
    //         $batchImportDetail->middle_name = $request->middle_name ?? $batchImportDetail->middle_name;
    //         $batchImportDetail->last_name = $request->last_name ?? $batchImportDetail->last_name;
    //         $batchImportDetail->email = $request->email ?? $batchImportDetail->email;
    //         $batchImportDetail->phone = $request->phone ?? $batchImportDetail->phone;
    //         $batchImportDetail->gender = $request->gender ?? $batchImportDetail->gender;
    //         $batchImportDetail->address = $request->address ?? $batchImportDetail->address;
    //         $batchImportDetail->national_id = $request->national_id ?? $batchImportDetail->national_id;
    //         $batchImportDetail->drivers_license_expiry = $request->drivers_license_expiry ?? $batchImportDetail->drivers_license_expiry;
    //         $batchImportDetail->date_of_birth = $request->date_of_birth ?? $batchImportDetail->date_of_birth;
    //         $batchImportDetail->is_18_or_above = $request->is_18_or_above ?? $batchImportDetail->is_18_or_above;
    //         $batchImportDetail->membership_type_name = $request->membership_type_name ?? $batchImportDetail->membership_type_name;
    //         $batchImportDetail->upload_status = $request->upload_status ?? $batchImportDetail->upload_status;
    //         $batchImportDetail->duplicate_status = $request->duplicate_status ?? $batchImportDetail->duplicate_status;
    //         $batchImportDetail->validation_errors = $request->validation_errors ?? $batchImportDetail->validation_errors;
    //         $batchImportDetail->raw_data = $request->raw_data ?? $batchImportDetail->raw_data;
    //         $batchImportDetail->created_by = $request->created_by ?? $batchImportDetail->created_by;
    //         $batchImportDetail->updated_by = $request->updated_by ?? $batchImportDetail->updated_by;

    //         // -----------------------------
    //         // Composite duplicate check using helper
    //         // -----------------------------
    //         $duplicateCheck = \App\Helper\CompositeDuplicateHelper::check([
    //             'first_name' => $batchImportDetail->first_name,
    //             'middle_name' => $batchImportDetail->middle_name,
    //             'last_name' => $batchImportDetail->last_name,
    //             'national_id' => $batchImportDetail->national_id,
    //         ]);

    //         if ($duplicateCheck['exists']) {
    //             $batchImportDetail->duplicate_status = 'true';
    //             $batchImportDetail->validation_errors = json_encode($duplicateCheck['errors']);
    //             // Optionally, mark as failed if duplicate prevents migration
    //             $batchImportDetail->upload_status = 'pending';
    //         } else {
    //             $batchImportDetail->duplicate_status = 'false';
    //             $batchImportDetail->validation_errors = null;
    //         }


    //         $batchImportDetail->save();
    //         return BatchImportDetailResponseHandler::sendUpdatedResponse($batchImportDetail);

    //     } catch (\Exception $e) {
    //         return BatchImportDetailResponseHandler::sendErrorResponse('An error occurred');
    //     }
    // }


    public function update(BatchImportDetailRequest $request, $id)
    {
        try {
            $batchImportDetail = BatchImportDetail::find($id);
            if (!$batchImportDetail) {
                return BatchImportDetailResponseHandler::sendErrorResponse('BatchImportDetail not found');
            }

            // Update basic contact fields
            $batchImportDetail->batch_import_id = $request->batch_import_id ?? $batchImportDetail->batch_import_id;
            $batchImportDetail->uuid = $request->uuid ?? $batchImportDetail->uuid;
            $batchImportDetail->code = $request->code ?? $batchImportDetail->code;
            $batchImportDetail->name = $request->name ?? $batchImportDetail->name;
            $batchImportDetail->photo = $request->photo ?? $batchImportDetail->photo;
            $batchImportDetail->phone_number = $request->phone_number ?? $batchImportDetail->phone_number;
            $batchImportDetail->email = $request->email ?? $batchImportDetail->email;
            $batchImportDetail->address = $request->address ?? $batchImportDetail->address;
            $batchImportDetail->date_of_birth = $request->date_of_birth ?? $batchImportDetail->date_of_birth;
            $batchImportDetail->date_of_joining = $request->date_of_joining ?? $batchImportDetail->date_of_joining;
            $batchImportDetail->employee_code = $request->employee_code ?? $batchImportDetail->employee_code;

            // Foreign keys
            $batchImportDetail->department_id = $request->department_id ?? $batchImportDetail->department_id;
            $batchImportDetail->designation_id = $request->designation_id ?? $batchImportDetail->designation_id;
            $batchImportDetail->company_id = $request->company_id ?? $batchImportDetail->company_id;
            $batchImportDetail->branch_id = $request->branch_id ?? $batchImportDetail->branch_id;

            // Status fields
            $batchImportDetail->status = $request->status ?? $batchImportDetail->status;
            $batchImportDetail->upload_status = $request->upload_status ?? $batchImportDetail->upload_status;
            $batchImportDetail->duplicate_status = isset($request->duplicate_status)
                ? filter_var($request->duplicate_status, FILTER_VALIDATE_BOOLEAN)
                : $batchImportDetail->duplicate_status;

            // Validation errors
            $batchImportDetail->validation_errors = $request->validation_errors ?? $batchImportDetail->validation_errors;

            // Duplicate tracking
            $batchImportDetail->duplicate_of_contact_id = $request->duplicate_of_contact_id ?? $batchImportDetail->duplicate_of_contact_id;
            $batchImportDetail->duplicate_reason = $request->duplicate_reason ?? $batchImportDetail->duplicate_reason;

            // Raw data
            $batchImportDetail->raw_data = $request->raw_data ?? $batchImportDetail->raw_data;

            // Audit fields
            $batchImportDetail->created_by = $request->created_by ?? $batchImportDetail->created_by;
            $batchImportDetail->updated_by = $request->updated_by ?? auth()->id() ?? $batchImportDetail->updated_by;

            // -----------------------------
            // Duplicate check using email and company_id
            // -----------------------------
            if (!empty($batchImportDetail->email) && !empty($batchImportDetail->company_id)) {
                $duplicateCheck = \App\Helpers\CompositeDuplicateHelper::check([
                    'email' => $batchImportDetail->email
                ], $batchImportDetail->company_id);

                if ($duplicateCheck['exists']) {
                    $batchImportDetail->duplicate_status = true;
                    $batchImportDetail->duplicate_of_contact_id = $duplicateCheck['contact_id'] ?? null;
                    $batchImportDetail->duplicate_reason = $duplicateCheck['message'] ?? 'Duplicate email found in this company';
                    $batchImportDetail->validation_errors = json_encode($duplicateCheck['errors']);
                    $batchImportDetail->upload_status = 'duplicate';
                } else {
                    // Only clear duplicate status if it was previously set as duplicate
                    if ($batchImportDetail->duplicate_status === true) {
                        $batchImportDetail->duplicate_status = false;
                        $batchImportDetail->duplicate_of_contact_id = null;
                        $batchImportDetail->duplicate_reason = null;
                    }
                    // Don't automatically clear validation_errors as they might be from other validations
                    if ($batchImportDetail->upload_status === 'duplicate') {
                        $batchImportDetail->upload_status = 'pending';
                    }
                }
            }

            $batchImportDetail->save();

            // Load relationships for response
            $batchImportDetail->load(['department', 'designation', 'company', 'branch', 'duplicateOfContact']);

            return BatchImportDetailResponseHandler::sendUpdatedResponse($batchImportDetail);
        } catch (\Exception $e) {
            \Log::error('BatchImportDetail update error: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'detail_id' => $id
            ]);

            return BatchImportDetailResponseHandler::sendErrorResponse(
                'An error occurred: ' . $e->getMessage()
            );
        }
    }

    public function destroy($id)
    {
        try {
            $batchImportDetail = BatchImportDetail::find($id);
            if (!$batchImportDetail) {
                return BatchImportDetailResponseHandler::sendErrorResponse('BatchImportDetail not found');
            }
            $batchImportDetail->delete();
            return BatchImportDetailResponseHandler::sendDeletedResponse($batchImportDetail);
        } catch (\Exception $e) {
            return BatchImportDetailResponseHandler::sendErrorResponse('An error occurred');
        }
    }
}
