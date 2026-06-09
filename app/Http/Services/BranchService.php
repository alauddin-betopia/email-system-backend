<?php

namespace App\Http\Services;

use App\Http\Enums\SystemMessages;
use App\Http\Requests\BranchRequest;
use App\Http\Responses\BranchResponseHandler;
use App\Models\Branch;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Helpers\Helper;
use Illuminate\Support\Str;

class BranchService
{
    public function create(BranchRequest $request)
    {
        try {
            DB::beginTransaction();

            $branch = new Branch();
            $branch->uuid = (string) Str::uuid();
            $branch->company_id = $request->company_id ?? null;
            $branch->name = $request->name ?? null;
            $branch->address = $request->address ?? null;
            $branch->created_by = $request->created_by ?? null;
            $branch->updated_by = $request->updated_by ?? null;
            $branch->save();

            // Example custom ID generation
            $branch->code = Helper::generateFormattedID(strtoupper(substr('Branch', 0, 4)), $branch->id);
            $branch->save();

            DB::commit();
            return BranchResponseHandler::sendCreatedResponse($branch);
        } catch (\Exception $e) {
            \Log::error('Branch creation error: ' . $e->getMessage());
            return response()->json(['message' => 'An error occurred', 'error' => $e->getMessage()], 500);
        }
    }

    // public function index(Request $request)
    // {
    //     try {
    //         $perPage = $request->get('per_page', 10);
    //         $search = $request->get('search', '');

    //         $data = Branch::when($search, function ($query, $search) {
    //             return $query->where('name', 'ILIKE', "%{$search}%")
    //                          ->orWhere('remarks', 'ILIKE', "%{$search}%")
    //                          ->orWhere('code', 'ILIKE', "%{$search}%");
    //         })->paginate($perPage);

    //         return BranchResponseHandler::sendFetchedResponse($data);
    //     } catch (\Exception $e) {
    //         return BranchResponseHandler::sendErrorResponse('An error occurred');
    //     }
    // }

    public function index(Request $request)
    {
        try {
            $perPage   = $request->get('per_page', 10);
            $search    = $request->get('search');
            $companyId = $request->get('company_id');

            $data = Branch::query()
                ->with(['company:id,company_name'])
                ->when($companyId, function ($query, $companyId) {
                    $query->where('company_id', $companyId);
                })
                ->when($search, function ($query) use ($search) {
                    $query->where(function ($q) use ($search) {
                        $q->where('name', 'ILIKE', "%{$search}%")
                            ->orWhere('code', 'ILIKE', "%{$search}%")
                            ->orWhere('address', 'ILIKE', "%{$search}%")
                            ->orWhereHas('company', function ($companyQuery) use ($search) {
                                $companyQuery->where('company_name', 'ILIKE', "%{$search}%");
                            });
                    });
                })
                ->latest()
                ->paginate($perPage);

            return BranchResponseHandler::sendFetchedResponse($data);
        } catch (\Throwable $e) {
            return BranchResponseHandler::sendErrorResponse('An error occurred');
        }
    }


    public function show($id)
    {
        try {
            $branch = Branch::find($id);
            if (!$branch) {
                return BranchResponseHandler::sendErrorResponse('Branch not found');
            }
            return BranchResponseHandler::sendFetchedResponse($branch);
        } catch (\Exception $e) {
            return BranchResponseHandler::sendErrorResponse('An error occurred');
        }
    }

    public function update(BranchRequest $request, $id)
    {
        try {
            $branch = Branch::find($id);
            if (!$branch) {
                return BranchResponseHandler::sendErrorResponse('Branch not found');
            }
            $branch->company_id = $request->company_id ?? $branch->company_id;
            $branch->name = $request->name ?? $branch->name;
            $branch->address = $request->address ?? $branch->address;
            $branch->created_by = $request->created_by ?? $branch->created_by;
            $branch->updated_by = $request->updated_by ?? $branch->updated_by;
            $branch->save();
            return BranchResponseHandler::sendUpdatedResponse($branch);
        } catch (\Exception $e) {
            return BranchResponseHandler::sendErrorResponse('An error occurred');
        }
    }

    public function destroy($id)
    {
        try {
            $branch = Branch::find($id);
            if (!$branch) {
                return BranchResponseHandler::sendErrorResponse('Branch not found');
            }
            $branch->delete();
            return BranchResponseHandler::sendDeletedResponse($branch);
        } catch (\Exception $e) {
            return BranchResponseHandler::sendErrorResponse('An error occurred');
        }
    }
}
