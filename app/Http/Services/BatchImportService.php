<?php

namespace App\Http\Services;

use App\Http\Enums\SystemMessages;
use App\Http\Requests\BatchImportRequest;
use App\Http\Responses\BatchImportResponseHandler;
use App\Models\BatchImport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Helpers\Helper;
use Illuminate\Support\Str;
use App\Jobs\ProcessBatchImportJob;
use App\Jobs\MigrateBatchImportJob;
use App\Imports\BatchImportExcelPreValidator;
use App\Models\BatchImportDetail;
use Maatwebsite\Excel\Facades\Excel;


class BatchImportService
{
    public function create(BatchImportRequest $request)
    {
        try {
            DB::beginTransaction();

            $batchImport = new BatchImport();
            $batchImport->uuid = (string) Str::uuid();
            $batchImport->file_name = $request->file_name ?? null;
            $batchImport->file_path = $request->file_path ?? null;
            $batchImport->file_size = $request->file_size ?? null;
            $batchImport->file_type = $request->file_type ?? null;
            $batchImport->created_by = $request->created_by ?? null;
            $batchImport->save();

            // Example custom ID generation
            $batchImport->code = Helper::generateFormattedID(strtoupper(substr('BatchImport', 0, 4)), $batchImport->id);
            $batchImport->save();


            /** ---------------------------------------
             * 2. INSERT ALL BATCH DETAILS (EXCEL ROWS)
             * --------------------------------------- */
            if ($request->has('details') && is_array($request->details)) {
                foreach ($request->details as $row) {

                    BatchImportDetail::create([
                        'batch_import_id'  => $batch->id,

                        'uuid'               => $row['uuid'] ?? \Str::uuid(), // auto-generate if not provided
                        'code'               => $row['code'] ?? null,
                        'name'               => trim($row['name'] ?? ''),
                        'photo'              => $row['photo'] ?? null,
                        'phone_number'       => $row['phone_number'] ?? null,
                        'email'              => trim($row['email'] ?? ''),
                        'address'            => $row['address'] ?? null,
                        'date_of_birth'      => isset($row['date_of_birth']) ? date('Y-m-d', strtotime($row['date_of_birth'])) : null,
                        'date_of_joining'    => isset($row['date_of_joining']) ? date('Y-m-d', strtotime($row['date_of_joining'])) : null,
                        'employee_code'      => $row['employee_code'] ?? null,

                        'department_id'      => $row['department_id'] ?? null,
                        'designation_id'     => $row['designation_id'] ?? null,
                        'company_id'         => $row['company_id'] ?? null,
                        'branch_id'          => $row['branch_id'] ?? null,

                        // Optional duplicate/validation tracking
                        'duplicate_status'   => $row['duplicate_status'] ?? null,
                        'validation_errors'  => isset($row['validation_errors']) ? json_encode($row['validation_errors']) : null,

                        // Optional: store raw row for auditing
                        'raw_data'           => isset($row['raw_data']) ? json_encode($row['raw_data']) : json_encode($row),

                        'created_by'         => $request->created_by ?? null,
                        'updated_by'         => null,
                    ]);
                }
            }


            DB::commit();
            return BatchImportResponseHandler::sendCreatedResponse($batchImport);
        } catch (\Exception $e) {
            \Log::error('BatchImport creation error: ' . $e->getMessage());
            return response()->json(['message' => 'An error occurred', 'error' => $e->getMessage()], 500);
        }
    }

    public function index(Request $request)
    {
        try {
            $perPage        = $request->get('per_page', 10);
            $search         = $request->get('search', '');
            $sortBy         = $request->get('sort_by', 'id');
            $sortDirection  = $request->get('sort_direction', 'desc');

            // Filters (add more if needed)
            $createdBy = $request->get('created_by');  // filter by uploader
            $fileType  = $request->get('file_type');
            $dateFrom  = $request->get('date_from');
            $dateTo    = $request->get('date_to');

            $data = BatchImport::query()

                // Global Search
                ->when($search, function ($query, $search) {
                    return $query->where(function ($q) use ($search) {
                        $q->where('file_name', 'ILIKE', "%{$search}%")
                            ->orWhere('file_type', 'ILIKE', "%{$search}%")
                            ->orWhere('file_size', 'ILIKE', "%{$search}%")
                            ->orWhere('code', 'ILIKE', "%{$search}%")
                            ->orWhere('uuid', 'ILIKE', "%{$search}%")
                            ->orWhere('created_by', 'ILIKE', "%{$search}%");
                    });
                })

                // Filters
                ->when($createdBy, fn($q) => $q->where('created_by', $createdBy))
                ->when($fileType, fn($q) => $q->where('file_type', $fileType))
                ->when($dateFrom, fn($q) => $q->whereDate('created_at', '>=', $dateFrom))
                ->when($dateTo, fn($q) => $q->whereDate('created_at', '<=', $dateTo))

                // Sorting
                ->orderBy($sortBy, $sortDirection)

                // Pagination
                ->paginate($perPage);

            return BatchImportResponseHandler::sendFetchedResponse($data);
        } catch (\Exception $e) {
            return BatchImportResponseHandler::sendErrorResponse(
                'An error occurred - ' . $e->getMessage()
            );
        }
    }

    // public function detail(Request $request, $id)
    // {
    //     try {
    //         // Pagination & Sorting
    //         $perPage        = $request->get('per_page', 10);
    //         $search         = $request->get('search', '');
    //         $sortBy         = $request->get('sort_by', 'id');
    //         $sortDirection  = $request->get('sort_direction', 'desc');

    //         // Filters
    //         $createdBy      = $request->get('created_by');
    //         $gender         = $request->get('gender');
    //         $membershipType = $request->get('membership_type_name');
    //         $duplicate      = $request->get('duplicate_status');
    //         $uploadStatus   = $request->get('upload_status');
    //         $dateFrom       = $request->get('date_from');
    //         $dateTo         = $request->get('date_to');

    //         // Fetch main batch record
    //         $batch = BatchImport::find($id);
    //         if (!$batch) {
    //             return BatchImportResponseHandler::sendErrorResponse('Batch not found');
    //         }

    //         $search = preg_replace('/\s+/', ' ', trim($search));
    //         $searchTerms = explode(' ', $search);

    //         // Query DETAILS with pagination
    //         $detailsQuery = $batch->details()
    //             ->when($search, function ($query) use ($searchTerms, $search) {

    //                 $query->where(function ($q) use ($searchTerms, $search) {

    //                     // 🔹 Individual column search (fast)
    //                     $q->where('first_name', 'ILIKE', "%{$search}%")
    //                         ->orWhere('middle_name', 'ILIKE', "%{$search}%")
    //                         ->orWhere('last_name', 'ILIKE', "%{$search}%");

    //                     // 🔹 Full-name tokenized search (important)
    //                     $q->orWhere(function ($nameQuery) use ($searchTerms) {
    //                         foreach ($searchTerms as $term) {
    //                             $nameQuery->whereRaw(
    //                                 "REGEXP_REPLACE(
    //                                     TRIM(
    //                                         COALESCE(first_name, '') || ' ' ||
    //                                         COALESCE(middle_name, '') || ' ' ||
    //                                         COALESCE(last_name, '')
    //                                     ),
    //                                     '\\s+',
    //                                     ' ',
    //                                     'g'
    //                                 ) ILIKE ?",
    //                                 ["%{$term}%"]
    //                             );
    //                         }
    //                     });
    //                     $q->orWhere('email', 'ILIKE', "%{$search}%")
    //                         ->orWhere('phone', 'ILIKE', "%{$search}%")
    //                         ->orWhere('gender', 'ILIKE', "%{$search}%")
    //                         ->orWhere('address', 'ILIKE', "%{$search}%")
    //                         ->orWhere('national_id', 'ILIKE', "%{$search}%")
    //                         ->orWhere('membership_type_name', 'ILIKE', "%{$search}%")
    //                         ->orWhere('upload_status', 'ILIKE', "%{$search}%")
    //                         ->orWhere('duplicate_status', 'ILIKE', "%{$search}%")
    //                         ->orWhere('created_by', 'ILIKE', "%{$search}%")
    //                         ->orWhere('updated_by', 'ILIKE', "%{$search}%");
    //                 });
    //             })

    //             // Filters
    //             ->when($createdBy, fn($q) => $q->where('created_by', $createdBy))
    //             ->when($gender, fn($q) => $q->where('gender', $gender))
    //             ->when($membershipType, fn($q) => $q->where('membership_type_name', $membershipType))
    //             ->when($duplicate, fn($q) => $q->where('duplicate_status', $duplicate))
    //             ->when($uploadStatus, fn($q) => $q->where('upload_status', $uploadStatus))
    //             ->when($dateFrom, fn($q) => $q->whereDate('created_at', '>=', $dateFrom))
    //             ->when($dateTo, fn($q) => $q->whereDate('created_at', '<=', $dateTo))

    //             // Sorting
    //             ->orderBy($sortBy, $sortDirection);


    //         // Paginate details
    //         $details = $detailsQuery->paginate($perPage);

    //         // Return combined response
    //         return BatchImportResponseHandler::sendFetchedResponse([
    //             'batch'   => $batch,
    //             'details' => $details,
    //         ]);
    //     } catch (\Exception $e) {
    //         return BatchImportResponseHandler::sendErrorResponse(
    //             'An error occurred - ' . $e->getMessage()
    //         );
    //     }
    // }

    public function detail(Request $request, $id)
    {
        try {
            // Pagination & Sorting
            $perPage        = $request->get('per_page', 10);
            $search         = $request->get('search', '');
            $sortBy         = $request->get('sort_by', 'id');
            $sortDirection  = $request->get('sort_direction', 'desc');

            // Filters
            $createdBy      = $request->get('created_by');
            $companyId      = $request->get('company_id');
            $branchId       = $request->get('branch_id');
            $departmentId   = $request->get('department_id');
            $designationId  = $request->get('designation_id');
            $duplicate      = $request->get('duplicate_status');
            $uploadStatus   = $request->get('upload_status');
            $dateFrom       = $request->get('date_from');
            $dateTo         = $request->get('date_to');

            // Fetch main batch record
            $batch = BatchImport::find($id);
            if (!$batch) {
                return BatchImportResponseHandler::sendErrorResponse('Batch not found');
            }

            $search = preg_replace('/\s+/', ' ', trim($search));
            $searchTerms = explode(' ', $search);

            // Query DETAILS with pagination
            $detailsQuery = $batch->details()
                ->when($search, function ($query) use ($searchTerms, $search) {
                    $query->where(function ($q) use ($searchTerms, $search) {
                        // Search in contact fields
                        $q->where('name', 'ILIKE', "%{$search}%")
                            ->orWhere('email', 'ILIKE', "%{$search}%")
                            ->orWhere('phone_number', 'ILIKE', "%{$search}%")
                            ->orWhere('employee_code', 'ILIKE', "%{$search}%")
                            ->orWhere('address', 'ILIKE', "%{$search}%")
                            ->orWhere('uuid', 'ILIKE', "%{$search}%")
                            ->orWhere('code', 'ILIKE', "%{$search}%")
                            ->orWhere('upload_status', 'ILIKE', "%{$search}%")
                            ->orWhere('duplicate_status', 'ILIKE', "%{$search}%")
                            ->orWhere('created_by', 'ILIKE', "%{$search}%")
                            ->orWhere('updated_by', 'ILIKE', "%{$search}%");

                        // Search in related models
                        $q->orWhereHas('department', function ($deptQuery) use ($search) {
                            $deptQuery->where('name', 'ILIKE', "%{$search}%");
                        })->orWhereHas('designation', function ($desigQuery) use ($search) {
                            $desigQuery->where('name', 'ILIKE', "%{$search}%");
                        })->orWhereHas('company', function ($compQuery) use ($search) {
                            $compQuery->where('name', 'ILIKE', "%{$search}%");
                        })->orWhereHas('branch', function ($branchQuery) use ($search) {
                            $branchQuery->where('name', 'ILIKE', "%{$search}%");
                        });
                    });
                })

                // Filters
                ->when($createdBy, fn($q) => $q->where('created_by', $createdBy))
                ->when($companyId, fn($q) => $q->where('company_id', $companyId))
                ->when($branchId, fn($q) => $q->where('branch_id', $branchId))
                ->when($departmentId, fn($q) => $q->where('department_id', $departmentId))
                ->when($designationId, fn($q) => $q->where('designation_id', $designationId))
                ->when($duplicate !== null, function ($q) use ($duplicate) {
                    // Handle boolean duplicate_status
                    if ($duplicate === 'true' || $duplicate === '1') {
                        $q->where('duplicate_status', true);
                    } elseif ($duplicate === 'false' || $duplicate === '0') {
                        $q->where('duplicate_status', false);
                    }
                })
                ->when($uploadStatus, fn($q) => $q->where('upload_status', $uploadStatus))
                ->when($dateFrom, fn($q) => $q->whereDate('created_at', '>=', $dateFrom))
                ->when($dateTo, fn($q) => $q->whereDate('created_at', '<=', $dateTo))

                // Include relationships for eager loading
                ->with(['department', 'designation', 'company', 'branch', 'duplicateOfContact'])

                // Sorting
                ->orderBy($sortBy, $sortDirection);

            // Paginate details
            $details = $detailsQuery->paginate($perPage);

            // Transform the data to include related model names
            $details->getCollection()->transform(function ($detail) {
                return [
                    'id' => $detail->id,
                    'uuid' => $detail->uuid,
                    'code' => $detail->code,
                    'name' => $detail->name,
                    'photo' => $detail->photo,
                    'phone_number' => $detail->phone_number,
                    'email' => $detail->email,
                    'address' => $detail->address,
                    'date_of_birth' => $detail->date_of_birth ? $detail->date_of_birth->format('Y-m-d') : null,
                    'date_of_joining' => $detail->date_of_joining ? $detail->date_of_joining->format('Y-m-d') : null,
                    'employee_code' => $detail->employee_code,

                    // Related data with names
                    'department' => $detail->department ? [
                        'id' => $detail->department->id,
                        'name' => $detail->department->name
                    ] : null,
                    'designation' => $detail->designation ? [
                        'id' => $detail->designation->id,
                        'name' => $detail->designation->name
                    ] : null,
                    'company' => $detail->company ? [
                        'id' => $detail->company->id,
                        'name' => $detail->company->name
                    ] : null,
                    'branch' => $detail->branch ? [
                        'id' => $detail->branch->id,
                        'name' => $detail->branch->name
                    ] : null,

                    // Status fields
                    'status' => $detail->status,
                    'upload_status' => $detail->upload_status,
                    'duplicate_status' => $detail->duplicate_status,

                    // Duplicate tracking
                    'duplicate_of_contact' => $detail->duplicateOfContact ? [
                        'id' => $detail->duplicateOfContact->id,
                        'name' => $detail->duplicateOfContact->name,
                        'email' => $detail->duplicateOfContact->email
                    ] : null,
                    'duplicate_reason' => $detail->duplicate_reason,

                    // Validation errors
                    'validation_errors' => $detail->validation_errors ? json_decode($detail->validation_errors, true) : null,

                    // Audit fields
                    'created_by' => $detail->created_by,
                    'updated_by' => $detail->updated_by,
                    'created_at' => $detail->created_at ? $detail->created_at->format('Y-m-d H:i:s') : null,
                    'updated_at' => $detail->updated_at ? $detail->updated_at->format('Y-m-d H:i:s') : null,
                ];
            });

            // Return combined response with summary statistics
            return BatchImportResponseHandler::sendFetchedResponse([
                'batch' => [
                    'id' => $batch->id,
                    'uuid' => $batch->uuid,
                    'code' => $batch->code,
                    'file_name' => $batch->file_name,
                    'file_path' => $batch->file_path,
                    'file_size' => $batch->file_size,
                    'file_type' => $batch->file_type,
                    'status' => $batch->status ?? 'pending',
                    'created_by' => $batch->created_by,
                    'created_at' => $batch->created_at ? $batch->created_at->format('Y-m-d H:i:s') : null,
                    'completed_at' => $batch->completed_at ? $batch->completed_at->format('Y-m-d H:i:s') : null,
                    'statistics' => [
                        'total_rows' => $batch->details()->count(),
                        'migrated' => $batch->details()->where('upload_status', 'migrated')->count(),
                        'pending' => $batch->details()->whereIn('upload_status', ['pending', null])->count(),
                        'failed' => $batch->details()->where('upload_status', 'failed')->count(),
                        'duplicates' => $batch->details()->where('duplicate_status', true)->count(),
                    ]
                ],
                'details' => $details,
            ]);
        } catch (\Exception $e) {
            \Log::error('BatchImport detail error: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'batch_id' => $id
            ]);

            return BatchImportResponseHandler::sendErrorResponse(
                'An error occurred - ' . $e->getMessage()
            );
        }
    }

    public function migrateBatch(Request $request)
    {
        $batchImportId = $request->batch_import_id;
        $rowIds = $request->batch_import_detail_ids;

        if (!$batchImportId && (!$rowIds || !is_array($rowIds))) {
            return response()->json([
                'success' => false,
                'message' => 'Provide either batch_import_id OR batch_import_detail_ids[]'
            ], 422);
        }

        // MODE 1 → migrate full batch
        if ($batchImportId) {
            MigrateBatchImportJob::dispatch($batchImportId, null);
            return response()->json([
                'success' => true,
                'message' => "Batch migration job queued for batch_import_id = {$batchImportId}"
            ]);
        }

        // MODE 2 → migrate selected rows
        MigrateBatchImportJob::dispatch(null, $rowIds);

        return response()->json([
            'success' => true,
            'message' => "Migration job queued for selected rows",
            'rows' => $rowIds
        ]);
    }


    public function show($id)
    {
        try {
            $batchImport = BatchImport::find($id);
            if (!$batchImport) {
                return BatchImportResponseHandler::sendErrorResponse('BatchImport not found');
            }
            return BatchImportResponseHandler::sendFetchedResponse($batchImport);
        } catch (\Exception $e) {
            return BatchImportResponseHandler::sendErrorResponse('An error occurred');
        }
    }

    // public function update(BatchImportRequest $request, $id)
    // {
    //     try {
    //         $batchImport = BatchImport::find($id);
    //         if (!$batchImport) {
    //             return BatchImportResponseHandler::sendErrorResponse('BatchImport not found');
    //         }
    //         $batchImport->file_name = $request->file_name ?? $batchImport->file_name;
    //         $batchImport->file_path = $request->file_path ?? $batchImport->file_path;
    //         $batchImport->file_size = $request->file_size ?? $batchImport->file_size;
    //         $batchImport->file_type = $request->file_type ?? $batchImport->file_type;
    //         $batchImport->created_by = $request->created_by ?? $batchImport->created_by;
    //         $batchImport->save();



    //         /** -----------------------------------------
    //          *  2. UPDATE BATCH DETAILS (IF SENT)
    //          * ----------------------------------------- */
    //         if ($request->has('details') && is_array($request->details)) {

    //             foreach ($request->details as $row) {

    //                 // Must include "id" from frontend to know which row to update
    //                 if (!isset($row['id'])) {
    //                     continue;
    //                 }

    //                 $detail = BatchImportDetail::where('batch_import_id', $batch->id)
    //                     ->where('id', $row['id'])
    //                     ->first();

    //                 if (!$detail) continue;

    //                 $detail->update([
    //                     'first_name'            => $row['first_name'] ?? $detail->first_name,
    //                     'middle_name'           => $row['middle_name'] ?? $detail->middle_name,
    //                     'last_name'             => $row['last_name'] ?? $detail->last_name,
    //                     'email'                 => $row['email'] ?? $detail->email,
    //                     'phone'                 => $row['phone'] ?? $detail->phone,
    //                     'gender'                => $row['gender'] ?? $detail->gender,
    //                     'address'               => $row['address'] ?? $detail->address,
    //                     'national_id'           => $row['national_id'] ?? $detail->national_id,
    //                     'drivers_license_expiry' => $row['drivers_license_expiry'] ?? $detail->drivers_license_expiry,
    //                     'date_of_birth'         => $row['date_of_birth'] ?? $detail->date_of_birth,
    //                     'is_18_or_above'        => $row['is_18_or_above'] ?? $detail->is_18_or_above,
    //                     'membership_type_name'  => $row['membership_type_name'] ?? $detail->membership_type_name,

    //                     'upload_status'         => $row['upload_status'] ?? $detail->upload_status,
    //                     'duplicate_status'      => $row['duplicate_status'] ?? $detail->duplicate_status,
    //                     'validation_errors'     => isset($row['validation_errors'])
    //                         ? json_encode($row['validation_errors'])
    //                         : $detail->validation_errors,

    //                     'raw_data'              => isset($row['raw_data'])
    //                         ? json_encode($row['raw_data'])
    //                         : $detail->raw_data,

    //                     'updated_by'            => $request->created_by ?? null,
    //                 ]);
    //             }
    //         }


    //         return BatchImportResponseHandler::sendUpdatedResponse($batchImport);
    //     } catch (\Exception $e) {
    //         return BatchImportResponseHandler::sendErrorResponse('An error occurred');
    //     }
    // }


    public function update(BatchImportRequest $request, $id)
    {
        try {
            $batchImport = BatchImport::find($id);
            if (!$batchImport) {
                return BatchImportResponseHandler::sendErrorResponse('BatchImport not found');
            }

            // Update batch header
            $batchImport->file_name = $request->file_name ?? $batchImport->file_name;
            $batchImport->file_path = $request->file_path ?? $batchImport->file_path;
            $batchImport->file_size = $request->file_size ?? $batchImport->file_size;
            $batchImport->file_type = $request->file_type ?? $batchImport->file_type;

            // Update status if provided
            if ($request->has('status')) {
                $batchImport->status = $request->status;
            }

            $batchImport->updated_by = auth()->id() ?? $batchImport->updated_by;
            $batchImport->save();

            /** -----------------------------------------
             *  2. UPDATE BATCH DETAILS (IF SENT)
             * ----------------------------------------- */
            if ($request->has('details') && is_array($request->details)) {

                foreach ($request->details as $row) {

                    // Must include "id" from frontend to know which row to update
                    if (!isset($row['id'])) {
                        continue;
                    }

                    $detail = BatchImportDetail::where('batch_import_id', $batchImport->id)
                        ->where('id', $row['id'])
                        ->first();

                    if (!$detail) continue;

                    // Prepare update data based on contacts table structure
                    $updateData = [
                        // Basic contact fields
                        'name' => $row['name'] ?? $detail->name,
                        'photo' => $row['photo'] ?? $detail->photo,
                        'phone_number' => $row['phone_number'] ?? $detail->phone_number,
                        'email' => $row['email'] ?? $detail->email,
                        'address' => $row['address'] ?? $detail->address,
                        'date_of_birth' => $row['date_of_birth'] ?? $detail->date_of_birth,
                        'date_of_joining' => $row['date_of_joining'] ?? $detail->date_of_joining,
                        'employee_code' => $row['employee_code'] ?? $detail->employee_code,

                        // Foreign keys
                        'department_id' => $row['department_id'] ?? $detail->department_id,
                        'designation_id' => $row['designation_id'] ?? $detail->designation_id,
                        'company_id' => $row['company_id'] ?? $detail->company_id,
                        'branch_id' => $row['branch_id'] ?? $detail->branch_id,

                        // Status fields
                        'status' => $row['status'] ?? $detail->status,
                        'upload_status' => $row['upload_status'] ?? $detail->upload_status,
                        'duplicate_status' => isset($row['duplicate_status'])
                            ? filter_var($row['duplicate_status'], FILTER_VALIDATE_BOOLEAN)
                            : $detail->duplicate_status,

                        // Validation errors
                        'validation_errors' => isset($row['validation_errors'])
                            ? (is_array($row['validation_errors'])
                                ? json_encode($row['validation_errors'])
                                : $row['validation_errors'])
                            : $detail->validation_errors,

                        // Duplicate tracking
                        'duplicate_of_contact_id' => $row['duplicate_of_contact_id'] ?? $detail->duplicate_of_contact_id,
                        'duplicate_reason' => $row['duplicate_reason'] ?? $detail->duplicate_reason,

                        // Raw data
                        'raw_data' => isset($row['raw_data'])
                            ? (is_array($row['raw_data'])
                                ? json_encode($row['raw_data'])
                                : $row['raw_data'])
                            : $detail->raw_data,

                        // UUID and code (usually not updated, but included just in case)
                        'uuid' => $row['uuid'] ?? $detail->uuid,
                        'code' => $row['code'] ?? $detail->code,

                        // Audit
                        'updated_by' => auth()->id() ?? $detail->updated_by,
                    ];

                    // Remove null values to avoid overwriting with null
                    $updateData = array_filter($updateData, function ($value) {
                        return $value !== null;
                    });

                    $detail->update($updateData);

                    // If email or company_id changed, re-check for duplicates
                    if (isset($row['email']) || isset($row['company_id'])) {
                        $this->recheckDuplicateStatus($detail);
                    }
                }
            }

            // Update batch statistics after details update
            $this->updateBatchStatistics($batchImport);

            return BatchImportResponseHandler::sendUpdatedResponse($batchImport->load('details'));
        } catch (\Exception $e) {
            \Log::error('BatchImport update error: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'batch_id' => $id
            ]);

            return BatchImportResponseHandler::sendErrorResponse(
                'An error occurred: ' . $e->getMessage()
            );
        }
    }

    /**
     * Recheck duplicate status for a detail row
     */
    private function recheckDuplicateStatus(BatchImportDetail $detail)
    {
        try {
            // Skip if no email or company_id
            if (empty($detail->email) || empty($detail->company_id)) {
                return;
            }

            // Check for existing contact with same email in same company
            $existingContact = Contact::where('email', $detail->email)
                ->where('company_id', $detail->company_id)
                ->whereNull('deleted_at')
                ->first();

            if ($existingContact) {
                $detail->update([
                    'duplicate_status' => true,
                    'duplicate_of_contact_id' => $existingContact->id,
                    'duplicate_reason' => 'Email already exists in this company',
                    'upload_status' => 'duplicate',
                    'validation_errors' => json_encode([
                        'duplicate_email' => "Email '{$detail->email}' already exists in company ID {$detail->company_id}"
                    ])
                ]);
            } else {
                // No duplicate found, but keep existing status unless it was specifically a duplicate
                if ($detail->duplicate_status === true) {
                    $detail->update([
                        'duplicate_status' => false,
                        'duplicate_of_contact_id' => null,
                        'duplicate_reason' => null,
                        'upload_status' => 'pending'
                    ]);
                }
            }
        } catch (\Exception $e) {
            \Log::error('Failed to recheck duplicate status', [
                'detail_id' => $detail->id,
                'error' => $e->getMessage()
            ]);
        }
    }

    /**
     * Update batch statistics
     */
    private function updateBatchStatistics(BatchImport $batch)
    {
        try {
            $statistics = [
                'total_rows' => $batch->details()->count(),
                'migrated' => $batch->details()->where('upload_status', 'migrated')->count(),
                'pending' => $batch->details()->whereIn('upload_status', ['pending', null])->count(),
                'failed' => $batch->details()->where('upload_status', 'failed')->count(),
                'duplicates' => $batch->details()->where('duplicate_status', true)->count(),
            ];

            // You can store these statistics in a JSON field if you have one
            if (isset($batch->statistics)) {
                $batch->statistics = $statistics;
                $batch->save();
            }
        } catch (\Exception $e) {
            \Log::error('Failed to update batch statistics', [
                'batch_id' => $batch->id,
                'error' => $e->getMessage()
            ]);
        }
    }


    /**
     * Creates the batch_import record and dispatches a job
     * to process the uploaded file into batch_import_details.
     *
     * Expects $request->file('file') or $request->file_path pre-uploaded.
     */
    public function createFromUpload(BatchImportRequest $request)
    {
        DB::beginTransaction();

        try {
            // Validate and store file
            if ($request->hasFile('file')) {
                $file = $request->file('file');


                // PREVALIDATION
                try {
                    $preValidator = new BatchImportExcelPreValidator();
                    Excel::import($preValidator, $file);
                } catch (\Illuminate\Validation\ValidationException $ve) {

                    // This is your custom structured array from prevalidator
                    // $errors = $ve->errors()['import'][0] ?? [];
                    $errors = $ve->errors()['import'] ?? [];

                    return response()->json([
                        'status'  => 'failed',
                        'message' => 'Validation failed before import.',
                        'errors' => $errors
                    ], 422);
                }



                // optionally validate mime / extension
                $allowed = ['xls', 'xlsx', 'csv'];
                if (!in_array(strtolower($file->getClientOriginalExtension()), $allowed)) {
                    return response()->json(['message' => 'Unsupported file type'], 422);
                }

                // store in storage/app/uploads e.g. uploads/{uuid}.{ext}
                $path = $file->store('uploads');
                $fileName = $file->getClientOriginalName();
                $fileSize = $file->getSize();
                $fileType = $file->getClientMimeType();
            } else {
                // if file already uploaded externally and you only pass file_path
                $path = $request->file_path ?? null;
                $fileName = $request->file_name ?? null;
                $fileSize = $request->file_size ?? null;
                $fileType = $request->file_type ?? null;
            }

            // create batch header
            $batch = new BatchImport();
            $batch->uuid = (string) Str::uuid();
            $batch->file_name = $fileName;
            $batch->file_path = $path;
            $batch->file_size = $fileSize;
            $batch->file_type = $fileType;
            $batch->created_by = auth()->id() ?? null;

            // $batch->status = 'pending';
            $batch->save();

            // generate code if needed
            $batch->code = Helper::generateFormattedID(strtoupper(substr('BatchImport', 0, 4)), $batch->id);
            $batch->save();

            $userId  = auth()->id() ?? null;

            // ProcessBatchImportJob::dispatch(
            //     $batch->id,
            //     $path,
            //     $userId
            // );

            $company_id = $request->company_id ?? null;
            $branch_id = $request->branch_id ?? null;
            $department_id = $request->department_id ?? null;
            $designation_id = $request->designation_id ?? null;
            \Log::info("Dispatching ProcessBatchImportJob for batch_id: {$batch->id}, file_path: {$path}, user_id: {$userId}", [
                'company_id' => $company_id,
                'branch_id' => $branch_id,
                'department_id' => $department_id,
                'designation_id' => $designation_id,
            ]);

            ProcessBatchImportJob::dispatch(
                $batch->id,
                $path,
                $userId,
                $company_id,
                $branch_id,
                $department_id,
                $designation_id
            );


            DB::commit();

            return BatchImportResponseHandler::sendCreatedResponse($batch);
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('BatchImportService::createFromUpload error: ' . $e->getMessage());
            return response()->json(['message' => 'An error occurred', 'error' => $e->getMessage()], 500);
        }
    }

    public function destroy($id)
    {
        try {
            $batchImport = BatchImport::find($id);
            if (!$batchImport) {
                return BatchImportResponseHandler::sendErrorResponse('BatchImport not found');
            }
            $batchImport->delete();
            return BatchImportResponseHandler::sendDeletedResponse($batchImport);
        } catch (\Exception $e) {
            return BatchImportResponseHandler::sendErrorResponse('An error occurred');
        }
    }
}
