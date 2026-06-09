<?php

namespace App\Http\Services;

use App\Http\Enums\SystemMessages;
use App\Http\Requests\DesignationRequest;
use App\Http\Responses\DesignationResponseHandler;
use App\Models\Designation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Helpers\Helper;
use Illuminate\Support\Str;

class DesignationService
{
    public function create(DesignationRequest $request)
    {
        try {
            DB::beginTransaction();

            $designation = new Designation();
            $designation->uuid = (string) Str::uuid();
            $designation->company_id = $request->company_id ?? null;
            $designation->department_id = $request->department_id ?? null;
            $designation->name = $request->name ?? null;
            $designation->description = $request->description ?? null;
            $designation->created_by = $request->created_by ?? null;
            $designation->updated_by = $request->updated_by ?? null;
            $designation->save();

            // Example custom ID generation
            $designation->code = Helper::generateFormattedID(strtoupper(substr('Designation', 0, 4)), $designation->id);
            $designation->save();

            DB::commit();
            return DesignationResponseHandler::sendCreatedResponse($designation);
        } catch (\Exception $e) {
            \Log::error('Designation creation error: ' . $e->getMessage());
            return response()->json(['message' => 'An error occurred', 'error' => $e->getMessage()], 500);
        }
    }

    // public function index(Request $request)
    // {
    //     try {
    //         $perPage = $request->get('per_page', 10);
    //         $search = $request->get('search', '');

    //         $data = Designation::when($search, function ($query, $search) {
    //             return $query->where('name', 'ILIKE', "%{$search}%")
    //                          ->orWhere('remarks', 'ILIKE', "%{$search}%")
    //                          ->orWhere('code', 'ILIKE', "%{$search}%");
    //         })->paginate($perPage);

    //         return DesignationResponseHandler::sendFetchedResponse($data);
    //     } catch (\Exception $e) {
    //         return DesignationResponseHandler::sendErrorResponse('An error occurred');
    //     }
    // }

    public function index(Request $request)
    {
        try {
            $perPage       = $request->get('per_page', 10);
            $search        = $request->get('search');
            $companyId     = $request->get('company_id');
            $departmentId  = $request->get('department_id');
            $branchId      = $request->get('branch_id');

            $data = Designation::query()
                ->with([
                    'company:id,company_name',
                    'department:id,name,branch_id',
                    'department.branch:id,name,company_id'
                ])
                ->when($companyId, function ($query, $companyId) {
                    $query->where('company_id', $companyId);
                })
                ->when($departmentId, function ($query, $departmentId) {
                    $query->where('department_id', $departmentId);
                })
                ->when($branchId, function ($query, $branchId) {
                    $query->whereHas('department', function ($q) use ($branchId) {
                        $q->where('branch_id', $branchId);
                    });
                })
                ->when($search, function ($query) use ($search) {
                    $query->where(function ($q) use ($search) {
                        // Designation fields
                        $q->where('name', 'ILIKE', "%{$search}%")
                            ->orWhere('code', 'ILIKE', "%{$search}%")
                            ->orWhere('description', 'ILIKE', "%{$search}%");

                        // Department name
                        $q->orWhereHas('department', function ($departmentQuery) use ($search) {
                            $departmentQuery->where('name', 'ILIKE', "%{$search}%");
                        });

                        // Branch name
                        $q->orWhereHas('department.branch', function ($branchQuery) use ($search) {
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


            return DesignationResponseHandler::sendFetchedResponse($data);
        } catch (\Throwable $e) {
            return DesignationResponseHandler::sendErrorResponse('An error occurred');
        }
    }


    public function show($id)
    {
        try {
            $designation = Designation::find($id);
            if (!$designation) {
                return DesignationResponseHandler::sendErrorResponse('Designation not found');
            }
            return DesignationResponseHandler::sendFetchedResponse($designation);
        } catch (\Exception $e) {
            return DesignationResponseHandler::sendErrorResponse('An error occurred');
        }
    }

    public function update(DesignationRequest $request, $id)
    {
        try {
            $designation = Designation::find($id);
            // dd($designation);
            if (!$designation) {
                return DesignationResponseHandler::sendErrorResponse('Designation not found');
            }
            $designation->company_id = $request->company_id ?? $designation->company_id;
            $designation->department_id = $request->department_id ?? $designation->department_id;
            $designation->name = $request->name ?? $designation->name;
            $designation->description = $request->description ?? $designation->description;
            $designation->created_by = $request->created_by ?? $designation->created_by;
            $designation->updated_by = $request->updated_by ?? $designation->updated_by;
            $designation->save();

            return DesignationResponseHandler::sendUpdatedResponse($designation);
        } catch (\Exception $e) {
            return DesignationResponseHandler::sendErrorResponse('An error occurred '. $e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            $designation = Designation::find($id);
            if (!$designation) {
                return DesignationResponseHandler::sendErrorResponse('Designation not found');
            }
            $designation->delete();
            return DesignationResponseHandler::sendDeletedResponse($designation);
        } catch (\Exception $e) {
            return DesignationResponseHandler::sendErrorResponse('An error occurred');
        }
    }
}
