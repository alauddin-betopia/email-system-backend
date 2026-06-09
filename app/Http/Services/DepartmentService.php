<?php

namespace App\Http\Services;

use App\Http\Enums\SystemMessages;
use App\Http\Requests\DepartmentRequest;
use App\Http\Responses\DepartmentResponseHandler;
use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Helpers\Helper;
use Illuminate\Support\Str;

class DepartmentService
{
    public function create(DepartmentRequest $request)
    {
        try {
            DB::beginTransaction();

            $department = new Department();
            $department->uuid = (string) Str::uuid();
            $department->company_id = $request->company_id ?? null;
            $department->branch_id = $request->branch_id ?? null;

            $department->name = $request->name ?? null;
            $department->description = $request->description ?? null;
            $department->created_by = $request->created_by ?? null;
            $department->updated_by = $request->updated_by ?? null;
            $department->save();

            // Example custom ID generation
            $department->code = Helper::generateFormattedID(strtoupper(substr('Department', 0, 4)), $department->id);
            $department->save();

            DB::commit();
            return DepartmentResponseHandler::sendCreatedResponse($department);
        } catch (\Exception $e) {
            \Log::error('Department creation error: ' . $e->getMessage());
            return response()->json(['message' => 'An error occurred', 'error' => $e->getMessage()], 500);
        }
    }

    // public function index(Request $request)
    // {
    //     try {
    //         $perPage = $request->get('per_page', 10);
    //         $search = $request->get('search', '');

    //         $data = Department::when($search, function ($query, $search) {
    //             return $query->where('name', 'ILIKE', "%{$search}%")
    //                          ->orWhere('remarks', 'ILIKE', "%{$search}%")
    //                          ->orWhere('code', 'ILIKE', "%{$search}%");
    //         })->paginate($perPage);

    //         return DepartmentResponseHandler::sendFetchedResponse($data);
    //     } catch (\Exception $e) {
    //         return DepartmentResponseHandler::sendErrorResponse('An error occurred');
    //     }
    // }


    public function index(Request $request)
    {
        try {
            $perPage   = $request->get('per_page', 10);
            $search    = $request->get('search');
            $companyId = $request->get('company_id');
            $branchId  = $request->get('branch_id');

            $data = Department::query()
                ->with([
                    'company:id,company_name',
                    'branch:id,name'
                ])
                ->when($companyId, function ($query, $companyId) {
                    $query->where('company_id', $companyId);
                })
                ->when($branchId, function ($query, $branchId) {
                    $query->where('branch_id', $branchId);
                })
                // ->when($search, function ($query) use ($search) {
                //     $query->where(function ($q) use ($search) {
                //         $q->where('name', 'ILIKE', "%{$search}%")
                //             ->orWhere('code', 'ILIKE', "%{$search}%");
                //     });
                // })
                ->when($search, function ($query) use ($search) {
                    $query->where(function ($q) use ($search) {
                        // Department fields
                        $q->where('name', 'ILIKE', "%{$search}%")
                            ->orWhere('code', 'ILIKE', "%{$search}%")
                            ->orWhere('description', 'ILIKE', "%{$search}%"); // Added description

                        // Branch name
                        $q->orWhereHas('branch', function ($branchQuery) use ($search) {
                            $branchQuery->where('name', 'ILIKE', "%{$search}%");
                        });

                        // Company name
                        $q->orWhereHas('company', function ($companyQuery) use ($search) {
                            $companyQuery->where('company_name', 'ILIKE', "%{$search}%");
                        });
                    });
                })
                ->latest()
                ->paginate($perPage);

            return DepartmentResponseHandler::sendFetchedResponse($data);
        } catch (\Throwable $e) {
            return DepartmentResponseHandler::sendErrorResponse('An error occurred');
        }
    }

    public function show($id)
    {
        try {
            $department = Department::find($id);
            if (!$department) {
                return DepartmentResponseHandler::sendErrorResponse('Department not found');
            }
            return DepartmentResponseHandler::sendFetchedResponse($department);
        } catch (\Exception $e) {
            return DepartmentResponseHandler::sendErrorResponse('An error occurred');
        }
    }

    public function update(DepartmentRequest $request, $id)
    {
        try {
            $department = Department::find($id);
            if (!$department) {
                return DepartmentResponseHandler::sendErrorResponse('Department not found');
            }
            $department->company_id = $request->company_id ?? $department->company_id;
            $department->branch_id = $request->branch_id ?? $department->branch_id;
            $department->name = $request->name ?? $department->name;
            $department->description = $request->description ?? $department->description;
            $department->created_by = $request->created_by ?? $department->created_by;
            $department->updated_by = $request->updated_by ?? $department->updated_by;
            $department->save();
            return DepartmentResponseHandler::sendUpdatedResponse($department);
        } catch (\Exception $e) {
            return DepartmentResponseHandler::sendErrorResponse('An error occurred');
        }
    }

    public function destroy($id)
    {
        try {
            $department = Department::find($id);
            if (!$department) {
                return DepartmentResponseHandler::sendErrorResponse('Department not found');
            }
            $department->delete();
            return DepartmentResponseHandler::sendDeletedResponse($department);
        } catch (\Exception $e) {
            return DepartmentResponseHandler::sendErrorResponse('An error occurred');
        }
    }
}
