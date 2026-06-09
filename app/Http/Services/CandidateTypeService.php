<?php

namespace App\Http\Services;

use App\Http\Enums\SystemMessages;
use App\Http\Requests\CandidateTypeRequest;
use App\Http\Responses\CandidateTypeResponseHandler;
use App\Models\CandidateType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Helpers\Helper;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;


class CandidateTypeService
{
    public function create(CandidateTypeRequest $request)
    {
        try {
            DB::beginTransaction();

            $candidateType = new CandidateType();
            $candidateType->uuid = (string) Str::uuid();
            $candidateType->name = $request->name;
            $candidateType->description = $request->description;
            $user = auth()->user();

            $candidateType->created_by = $user?->id;

            $candidateType->save();

            // Example custom ID generation
            $candidateType->code = Helper::generateFormattedID(strtoupper(substr('CandidateType', 0, 5)), $candidateType->id);
            $candidateType->save();

            DB::commit();
            return CandidateTypeResponseHandler::sendCreatedResponse($candidateType);
        } catch (\Exception $e) {
            Log::error('CandidateType creation error: ' . $e->getMessage());
            return response()->json(['message' => 'An error occurred', 'error' => $e->getMessage()], 500);
        }
    }

    public function index(Request $request)
    {
        try {
            $perPage = $request->get('per_page', 10);
            $search = $request->get('search', '');

            $user = auth()->user();
            $roleNames = $user ? $user->getRoleNames()->toArray() : [];
            $isGlobalAdmin = in_array('Super Admin', $roleNames) || in_array('Election Commission', $roleNames);

            $data = CandidateType::when($search, function ($query, $search) {
                return $query->where('name', 'ILIKE', "%{$search}%")
                    ->orWhere('uuid', 'ILIKE', "%{$search}%")
                    ->orWhere('code', 'ILIKE', "%{$search}%");
            })
                // If not global admin, scope candidateTypes to where user belongs (user->candidateType_id)
                ->when(!$isGlobalAdmin && $user, fn($q) => $q->where('id', $user->candidateType_id))
                ->orderBy('id', 'asc')
                ->paginate($perPage);

            return CandidateTypeResponseHandler::sendFetchedResponse($data);
        } catch (\Exception $e) {
            return CandidateTypeResponseHandler::sendErrorResponse('An error occurred - ' . $e->getMessage());
        }
    }

    public function show($id)
    {
        try {
            $candidateType = CandidateType::find($id);
            if (!$candidateType) {
                return CandidateTypeResponseHandler::sendErrorResponse('CandidateType not found');
            }
            return CandidateTypeResponseHandler::sendFetchedResponse($candidateType);
        } catch (\Exception $e) {
            Log::error('CandidateType Fetching error: ' . $e->getMessage());
            return CandidateTypeResponseHandler::sendErrorResponse('An error occurred - ' . $e->getMessage());
        }
    }

    public function update(CandidateTypeRequest $request, $id)
    {
        try {
            $candidateType = CandidateType::find($id);

            if (!$candidateType) {
                return CandidateTypeResponseHandler::sendErrorResponse('CandidateType not found');
            }

            $candidateType->name = $request->name ?? $candidateType->name;
            $candidateType->description = $request->description ?? $candidateType->description;
            $candidateType->save();

            return CandidateTypeResponseHandler::sendUpdatedResponse($candidateType);
        } catch (\Exception $e) {
            Log::error('CandidateType Update Service Error:', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'candidateType_id' => $id,
                'request_data' => $request->all()
            ]);
            return CandidateTypeResponseHandler::sendErrorResponse('An error occurred - ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            $candidateType = CandidateType::with('candidates')->find($id);
            if (!$candidateType) {
                return CandidateTypeResponseHandler::sendErrorResponse('CandidateType not found');
            }
            // Check for both active and soft-deleted candidates
            $candidatesCount = $candidateType->candidates()->withTrashed()->count();
            if ($candidatesCount > 0) {
                return CandidateTypeResponseHandler::sendErrorResponse('Cannot delete CandidateType with associated Candidates.');
            }
            $candidateType->delete();
            return CandidateTypeResponseHandler::sendDeletedResponse($candidateType);
        } catch (\Exception $e) {
            return CandidateTypeResponseHandler::sendErrorResponse('An error occurred - ' . $e->getMessage());
        }
    }
}
