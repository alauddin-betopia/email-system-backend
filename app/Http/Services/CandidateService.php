<?php

namespace App\Http\Services;

use App\Http\Enums\SystemMessages;
use App\Http\Requests\CandidateRequest;
use App\Http\Responses\CandidateResponseHandler;
use App\Models\Candidate;
use App\Models\Panel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Helpers\Helper;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Helpers\GlobalResponse;

class CandidateService
{
    public function create(CandidateRequest $request)
    {
        try {
            DB::beginTransaction();

            $candidate = new Candidate();
            $candidate->uuid = (string) Str::uuid();
            $candidate->name = $request->name;
            $candidate->candidate_type_id = $request->candidate_type_id;
            $candidate->panel_id = $request->panel_id;
            if ($request->hasFile('photo_url')) {
                $candidate->photo_url = GlobalResponse::uploadImage($request->file('photo_url'), 'candidate_images', '', '');
            } else {
                $candidate->photo_url = null;
            }

            if ($request->hasFile('symbol')) {
                $candidate->symbol = GlobalResponse::uploadImage($request->file('symbol'), 'symbol_images', '', '');
            } else {
                $candidate->symbol = null;
            }
            // Set created_by if authenticated
            $user = auth()->user();
            $candidate->created_by = $user->id ?? null;
            $candidate->save();
            // Example custom ID generation
            $candidate->code = Helper::generateFormattedID(strtoupper(substr('Candidate',0,5)), $candidate->id);
            $candidate->save();

            DB::commit();
            return CandidateResponseHandler::sendCreatedResponse($candidate);
        } catch (\Exception $e) {
            Log::error('Candidate creation error: ' . $e->getMessage());
            return response()->json(['message' => 'An error occurred','error' => $e->getMessage()], 500);
        }
    }

    public function index(Request $request)
    {
        try {
            $perPage = $request->get('per_page', 10);
            $search = $request->get('search', '');

            $user = auth()->user();
            $data = Candidate::with('candidateType','panel')->when($search, function ($query, $search) {
                return $query->where('name', 'ILIKE', "%{$search}%")
                             ->orWhere('uuid', 'ILIKE', "%{$search}%")
                             ->orWhere('code', 'ILIKE', "%{$search}%");
            })
            ->paginate($perPage);

            return CandidateResponseHandler::sendFetchedResponse($data);
        } catch (\Exception $e) {
            return CandidateResponseHandler::sendErrorResponse('An error occurred - ' . $e->getMessage());
        }
    }

    // public function index(Request $request)
    // {
    //     try {
    //         $perPage = $request->get('per_page', 10);
    //         $search = $request->get('search', '');

    //         $data = Candidate::with(['candidateType', 'panel'])
    //             ->when($search, function ($query, $search) {
    //                 return $query->where(function ($q) use ($search) {
    //                     $q->where('name', 'ILIKE', "%{$search}%")
    //                         ->orWhere('uuid', 'ILIKE', "%{$search}%")
    //                         ->orWhere('code', 'ILIKE', "%{$search}%")
    //                         ->orWhereHas('panel', function ($p) use ($search) {
    //                             if (is_numeric($search)) {
    //                                 $p->where('id', $search);
    //                             } else {
    //                                 $p->where('name', 'ILIKE', "%{$search}%");
    //                             }
    //                         });
    //                 });
    //             })
    //             ->paginate($perPage);

    //         return CandidateResponseHandler::sendFetchedResponse($data);
    //     } catch (\Exception $e) {
    //         return CandidateResponseHandler::sendErrorResponse('An error occurred - ' . $e->getMessage());
    //     }
    // }


    // public function index(Request $request)
    // {
    //     try {
    //         $perPage = $request->get('per_page', 10);
    //         $search = $request->get('search', '');

    //         // 🔹 Get all panels with their candidates
    //         $panels = Panel::with(['candidates' => function ($query) use ($search) {
    //             $query->with('candidateType');

    //             // Apply search filter if provided
    //             if ($search) {
    //                 $query->where(function ($q) use ($search) {
    //                     $q->where('name', 'ILIKE', "%{$search}%")
    //                         ->orWhere('uuid', 'ILIKE', "%{$search}%")
    //                         ->orWhere('code', 'ILIKE', "%{$search}%");
    //                 });
    //             }
    //         }])
    //             ->paginate($perPage);

    //         // 🔹 Format response: group candidates under each panel
    //         $result = $panels->through(function ($panel) {
    //             return [
    //                 'panel_id' => $panel->id,
    //                 'panel_name' => $panel->name,
    //                 'panel_code' => $panel->code ?? null,
    //                 'candidates' => $panel->candidates->map(function ($candidate) {
    //                     return [
    //                         'id' => $candidate->id,
    //                         'uuid' => $candidate->uuid,
    //                         'name' => $candidate->name,
    //                         'code' => $candidate->code,
    //                         'candidate_type' => optional($candidate->candidateType)->name,
    //                     ];
    //                 }),
    //             ];
    //         });

    //         return response()->json([
    //             'success' => true,
    //             'message' => 'Candidates fetched per panel successfully.',
    //             'data' => $result,
    //             'pagination' => [
    //                 'current_page' => $panels->currentPage(),
    //                 'per_page' => $panels->perPage(),
    //                 'total' => $panels->total(),
    //                 'last_page' => $panels->lastPage(),
    //             ]
    //         ]);
    //     } catch (\Exception $e) {
    //         \Log::error('Candidate index error: ' . $e->getMessage());
    //         return response()->json([
    //             'success' => false,
    //             'message' => 'An error occurred while fetching candidates.',
    //             'error' => $e->getMessage()
    //         ], 500);
    //     }
    // }



    public function getCandidates(Request $request)
    {
        try {
            $perPage = $request->get('per_page', 10);
            $search = $request->get('search', '');

            // 🔹 Eager-load all data efficiently
            $panels = Panel::with(['candidates.candidateType'])
                ->paginate($perPage);

            // 🔹 Transform and group candidates by their type under each panel
            $result = $panels->through(function ($panel) use ($search) {
                // Filter candidates if search term exists
                $filteredCandidates = $panel->candidates->filter(function ($candidate) use ($search) {
                    if (!$search) return true;

                    return str_contains(strtolower($candidate->name), strtolower($search))
                        || str_contains(strtolower($candidate->uuid), strtolower($search))
                        || str_contains(strtolower($candidate->code), strtolower($search))
                        || str_contains(strtolower(optional($candidate->candidateType)->name), strtolower($search));
                });

                // Group candidates by candidate type
                $groupedByType = $filteredCandidates->groupBy(function ($candidate) {
                    return optional($candidate->candidateType)->name ?? 'Uncategorized';
                });

                // 🔹 Group candidates by candidate type
                $candidateTypes = $filteredCandidates
                    ->groupBy(function ($candidate) {
                        return optional($candidate->candidateType)->id ?? 0; // Use candidate type ID as key
                    })
                    ->sortKeys() // Sort candidate types by ID
                    ->map(function ($candidates, $typeId) {
                        $typeName = optional($candidates->first()->candidateType)->name ?? 'Uncategorized';

                        return [
                            'candidate_type_id' => $typeId,
                            'candidate_type_name' => $typeName,
                            'candidates' => $candidates
                                ->sortBy('id') // Order candidates by ID within this type
                                ->map(function ($candidate) {
                                    return [
                                        'id' => $candidate->id,
                                        'uuid' => $candidate->uuid,
                                        'name' => $candidate->name,
                                        'code' => $candidate->code,
                                        'photo_url' => $candidate->photo_url,
                                    ];
                                })->values(),
                        ];
                    })->values();



                return [
                    'panel_id' => $panel->id,
                    'panel_name' => $panel->name,
                    'panel_code' => $panel->code ?? null,
                    'candidate_types' => $candidateTypes,
                ];
            });

            return response()->json([
                'success' => true,
                'message' => 'Candidates fetched per panel and type successfully.',
                'data' => $result,
                'pagination' => [
                    'current_page' => $panels->currentPage(),
                    'per_page' => $panels->perPage(),
                    'total' => $panels->total(),
                    'last_page' => $panels->lastPage(),
                ]
            ]);
        } catch (\Exception $e) {
            \Log::error('Candidate index error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while fetching candidates.',
                'error' => $e->getMessage()
            ], 500);
        }
    }


    public function show($id)
    {
        try {
            $candidate = Candidate::with('candidateType','panel')->find($id);
            if (!$candidate) {
                return CandidateResponseHandler::sendErrorResponse('Candidate not found');
            }
            return CandidateResponseHandler::sendFetchedResponse($candidate);
        } catch (\Exception $e) {
            Log::error('Candidate Fetching error: ' . $e->getMessage());
            return CandidateResponseHandler::sendErrorResponse('An error occurred - ' . $e->getMessage());
        }
    }

    public function update(CandidateRequest $request, $id)
    {

        try {
            $candidate = Candidate::find($id);

            if (!$candidate) {
                return CandidateResponseHandler::sendErrorResponse('Candidate not found');
            }
            // Update basic fields
            $candidate->name = $request->input('name', $candidate->name);
            $candidate->candidate_type_id = $request->input('candidate_type_id', $candidate->candidate_type_id);
            $candidate->panel_id = $request->input('panel_id', $candidate->panel_id);
            // Update images (photo and symbol)
            $this->updatePhotoInfo($candidate, $request);
            $this->updateSymbolInfo($candidate, $request);

            $candidate->save();
            return CandidateResponseHandler::sendUpdatedResponse($candidate);

        } catch (\Exception $e) {
            return CandidateResponseHandler::sendErrorResponse('An error occurred - ' . $e->getMessage());
        }
    }

    // public function update1(CandidateRequest $request, $id)
    // {
    //     // $allData = $request->all();
    //     // $validatedData = $request->validated();
    //     $candidate = Candidate::find($id);

    //     if (!$candidate) {
    //         return CandidateResponseHandler::sendErrorResponse('Candidate not found');
    //     }

    //     // Only update provided fields
    //     $candidate->fill($data);

    //     // Handle images
    //     $this->updatePhotoInfo($candidate, $request);
    //     $this->updateSymbolInfo($candidate, $request);

    //     $candidate->save();

    //     return CandidateResponseHandler::sendUpdatedResponse($candidate);
    // }

    public function destroy($id)
    {
        try {
            $candidate = Candidate::find($id);
            if (!$candidate) {
                return CandidateResponseHandler::sendErrorResponse('Candidate not found');
            }
            if(!empty($candidate->photo_url))
            {
                GlobalResponse::deleteImage($candidate->photo_url);
            }
            if(!empty($candidate->symbol))
            {
                GlobalResponse::deleteImage($candidate->symbol);
            }

            $candidate->delete();
            return CandidateResponseHandler::sendDeletedResponse($candidate);
        } catch (\Exception $e) {
            return CandidateResponseHandler::sendErrorResponse('An error occurred - ' . $e->getMessage());
        }
    }

    protected function updatePhotoInfo($candidate, $request)
    {

        if ($request->hasFile('photo_url')) {
            Log::info('Photo upload detected.');
            // // Delete old photo if updating
            if (!empty($candidate->photo_url)) {
                GlobalResponse::deleteImage($candidate->photo_url);
                Log::info('Deleted old photo: ' . $candidate->photo_url);
            }
            // Define the folder where the file will be stored
            $folderName = 'candidate_images';
            // Upload new image (assuming GlobalResponse::uploadImage handles Storage::put)
            $path = GlobalResponse::uploadImage($request->file('photo_url'), $folderName, '', '');
            Log::info('Photo uploaded to S3 path: ' . $path);
            // Save to DB immediately
          return  $candidate->photo_url = $path;
        }
    }

    protected function updateSymbolInfo($candidate, $request)
    {
         if ($request->hasFile('symbol')) {
            Log::info('Symbol upload detected.');
            // // Delete old photo if updating
            if (!empty($candidate->symbol)) {
                GlobalResponse::deleteImage($candidate->symbol);
                Log::info('Deleted old Symbol: ' . $candidate->symbol);
            }
            // Define the folder where the file will be stored
            $folderName = 'symbol_images';
            // Upload new image (assuming GlobalResponse::uploadImage handles Storage::put)
            $path = GlobalResponse::uploadImage($request->file('symbol'), $folderName);
            Log::info('Symbol uploaded to S3 path: ' . $path);
            // Save to DB immediately
            $candidate->symbol = $path;
        }
    }
}
