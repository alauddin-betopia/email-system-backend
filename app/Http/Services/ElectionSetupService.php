<?php

namespace App\Http\Services;

use App\Http\Enums\SystemMessages;
use App\Http\Requests\ElectionSetupRequest;
use App\Http\Responses\ElectionSetupResponseHandler;
use App\Models\ElectionSetup;
use App\Models\VoterSecretKeysEight;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Helpers\Helper;
use App\Models\Panel;
use App\Models\VoteTransaction;
use App\Models\VoteTransactionsManual;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
use App\Services\FirebaseService;

class ElectionSetupService
{

    protected FirebaseService $firebaseService;

    public function __construct(FirebaseService $firebaseService)
    {
        $this->firebaseService = $firebaseService;
    }

    /**
     * Create a new Election Setup
     */
    public function create(ElectionSetupRequest $request)
    {
        try {
            DB::beginTransaction();

            $electionSetup = new ElectionSetup();
            $electionSetup->uuid = (string) Str::uuid();
            $electionSetup->election_name = $request->election_name;
            $electionSetup->election_date = $request->election_date;
            $electionSetup->from_time = $request->from_time;
            $electionSetup->to_time = $request->to_time;
            $electionSetup->location = $request->location ?? null;
            $electionSetup->description = $request->description ?? null;
            $electionSetup->election_status = ElectionSetup::ELECTION_STATUS_PENDING;
            $electionSetup->voting_count_status = ElectionSetup::VOTING_COUNT_STATUS_NOT_STARTED;

            // 🔹 New scheduling controls
            $electionSetup->import_close_date_time = $request->import_close_date_time ?? null;
            $electionSetup->panel_admin_registration_close_date_time = $request->panel_admin_registration_close_date_time ?? null;
            $electionSetup->individual_payment_close_date_time = $request->individual_payment_close_date_time ?? null;
            $electionSetup->ec_superadmin_input_access_close_date_time = $request->ec_superadmin_input_access_close_date_time ?? null;
            $electionSetup->driver_link = $request->driver_link ?? null;

            // Set created_by if authenticated
            $user = auth()->user();
            $electionSetup->created_by = $user->id ?? null;
            $electionSetup->save();

            // Generate formatted code
            $electionSetup->code = Helper::generateFormattedID(strtoupper(substr('ElectionSetup', 0, 5)), $electionSetup->id);
            $electionSetup->save();

            DB::commit();
            return ElectionSetupResponseHandler::sendCreatedResponse($electionSetup);
        } catch (\Exception $e) {
            Log::error('ElectionSetup creation error: ' . $e->getMessage());
            DB::rollBack();
            return response()->json(['message' => 'An error occurred', 'error' => $e->getMessage()], 500);
        }
    }

    /**
     * List all election setups
     */
    public function index(Request $request)
    {
        try {
            $perPage = $request->get('per_page', 10);
            $search = $request->get('search', '');

            $data = ElectionSetup::when($search, function ($query, $search) {
                return $query->where('election_name', 'ILIKE', "%{$search}%")
                    ->orWhere('uuid', 'ILIKE', "%{$search}%")
                    ->orWhere('code', 'ILIKE', "%{$search}%");
            })->paginate($perPage);

            return ElectionSetupResponseHandler::sendFetchedResponse($data);
        } catch (\Exception $e) {
            return ElectionSetupResponseHandler::sendErrorResponse('An error occurred - ' . $e->getMessage());
        }
    }

    /**
     * Show election setup by ID
     */
    public function show($id)
    {
        try {
            $electionSetup = ElectionSetup::find($id);
            if (!$electionSetup) {
                return ElectionSetupResponseHandler::sendErrorResponse('ElectionSetup not found');
            }
            return ElectionSetupResponseHandler::sendFetchedResponse($electionSetup);
        } catch (\Exception $e) {
            Log::error('ElectionSetup Fetching error: ' . $e->getMessage());
            return ElectionSetupResponseHandler::sendErrorResponse('An error occurred - ' . $e->getMessage());
        }
    }

    public function update(ElectionSetupRequest $request, $id)
    {

        DB::beginTransaction();
        
        try {
            $electionSetup = ElectionSetup::find($id);
            if (!$electionSetup) {
                return ElectionSetupResponseHandler::sendErrorResponse('Election setup not found');
            }

            // ✅ Only update when present in the request
            if ($request->has('election_name')) {
                $electionSetup->election_name = $request->election_name;
            }
            if ($request->has('election_date')) {
                $electionSetup->election_date = $request->election_date;
            }
            if ($request->has('from_time')) {
                $electionSetup->from_time = $request->from_time;
            }
            if ($request->has('to_time')) {
                $electionSetup->to_time = $request->to_time;
            }
            if ($request->has('location')) {
                $electionSetup->location = $request->location;
            }
            if ($request->has('description')) {
                $electionSetup->description = $request->description;
            }            
            if ($request->has('election_status')) {
                $electionSetup->election_status = $request->election_status;
            }
            if ($request->has('voting_count_status')) {
                $electionSetup->voting_count_status = $request->voting_count_status;
            }
            if ($request->has('driver_link')) {
                $electionSetup->driver_link = $request->driver_link;
            }

            // 🔹 Scheduling controls (keep old if not passed)
            $electionSetup->import_close_date_time = $request->import_close_date_time ?? $electionSetup->import_close_date_time;
            $electionSetup->panel_admin_registration_close_date_time = $request->panel_admin_registration_close_date_time ?? $electionSetup->panel_admin_registration_close_date_time;
            $electionSetup->individual_payment_close_date_time = $request->individual_payment_close_date_time ?? $electionSetup->individual_payment_close_date_time;
            $electionSetup->ec_superadmin_input_access_close_date_time = $request->ec_superadmin_input_access_close_date_time ?? $electionSetup->ec_superadmin_input_access_close_date_time;

            $electionSetup->save();            
            // 🔹 Update Firebase
            $this->updateFirebase($electionSetup);

            DB::commit();

            return ElectionSetupResponseHandler::sendUpdatedResponse($electionSetup);
        } catch (\Exception $e) {
            Log::error('ElectionSetup Update Error:', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'electionSetup_id' => $id,
                'request_data' => $request->all()
            ]);

            return ElectionSetupResponseHandler::sendErrorResponse('An error occurred - ' . $e->getMessage());
        }
    }

    /**
     * Update the election setup node in Firebase.
     */
    public function updateFirebase(ElectionSetup $electionSetup): void
    {
        $db = $this->firebaseService->getDatabase();
        $reference = $db->getReference('elections/' . $electionSetup->id);
        
        \Log::info("Updating Firebase election node for ElectionSetup ID: {$electionSetup->id}");
        $reference->update([
            'election_name' => $electionSetup->election_name,
            'election_date' => $electionSetup->election_date,
            'from_time' => $electionSetup->from_time,
            'to_time' => $electionSetup->to_time,
            'location' => $electionSetup->location,
            'description' => $electionSetup->description,
            'import_close_date_time' => $electionSetup->import_close_date_time,
            'panel_admin_registration_close_date_time' => $electionSetup->panel_admin_registration_close_date_time,
            'individual_payment_close_date_time' => $electionSetup->individual_payment_close_date_time,
            'ec_superadmin_input_access_close_date_time' => $electionSetup->ec_superadmin_input_access_close_date_time,
            'election_status' => $electionSetup->election_status,
            'voting_count_status' => $electionSetup->voting_count_status,
            'driver_link' => $electionSetup->driver_link,
        ]);
    }

    /**
     * Delete election setup
     */
    public function destroy($id)
    {
        try {
            $electionSetup = ElectionSetup::find($id);
            if (!$electionSetup) {
                return ElectionSetupResponseHandler::sendErrorResponse('ElectionSetup not found');
            }
            $electionSetup->delete();
            return ElectionSetupResponseHandler::sendDeletedResponse($electionSetup);
        } catch (\Exception $e) {
            return ElectionSetupResponseHandler::sendErrorResponse('An error occurred - ' . $e->getMessage());
        }
    }

    // public function electionCandidatesVoteCount(Request $request)
    // {
    //     try {
    //         $perPage = $request->get('per_page', 100);
    //         $search = $request->get('search', '');

    //         // 🔹 Eager-load all panels with candidates and candidate types
    //         $panels = Panel::with(['candidates.candidateType'])
    //             ->paginate($perPage);

    //         // 🔹 Get all candidate UUIDs for S2 vote count API
    //         $allCandidateUuids = $panels->flatMap(function ($panel) {
    //             return $panel->candidates->pluck('uuid');
    //         })->toArray();

    //         // 🔹 Call S2 to get digital vote counts
    //         $s2Response = Http::post(env('ELECTION_URL') . '/vote/count', [
    //             'candidate_ids' => $allCandidateUuids,
    //         ]);

    //         $digitalVotes = $s2Response->successful() ? $s2Response->json('data') ?? [] : [];

    //         // 🔹 Fetch manual votes from VoteTransactionsManual (match by candidate id)
    //         $allCandidateIds = $panels->flatMap(function ($panel) {
    //             return $panel->candidates->pluck('id');
    //         })->toArray();

    //         $manualVotes = VoteTransactionsManual::select('candidate_id', DB::raw('COUNT(*) as total'))
    //             ->whereIn('candidate_id', $allCandidateIds)
    //             ->groupBy('candidate_id')
    //             ->pluck('total', 'candidate_id')
    //             ->toArray();

    //         // 🔹 Transform and group candidates by type under each panel
    //         $result = $panels->through(function ($panel) use ($search, $digitalVotes, $manualVotes) {
    //             $filteredCandidates = $panel->candidates->filter(function ($candidate) use ($search) {
    //                 if (!$search) return true;

    //                 return str_contains(strtolower($candidate->name), strtolower($search))
    //                     || str_contains(strtolower($candidate->uuid), strtolower($search))
    //                     || str_contains(strtolower($candidate->code), strtolower($search))
    //                     || str_contains(strtolower(optional($candidate->candidateType)->name), strtolower($search));
    //             });

    //             $candidateTypes = $filteredCandidates
    //                 ->groupBy(function ($candidate) {
    //                     return optional($candidate->candidateType)->id ?? 0;
    //                 })
    //                 ->sortKeys()
    //                 ->map(function ($candidates, $typeId) use ($digitalVotes, $manualVotes) {
    //                     $typeName = optional($candidates->first()->candidateType)->name ?? 'Uncategorized';

    //                     return [
    //                         'candidate_type_id' => $typeId,
    //                         'candidate_type_name' => $typeName,
    //                         'candidates' => $candidates
    //                             ->sortBy('id')
    //                             ->map(function ($candidate) use ($digitalVotes, $manualVotes) {
    //                                 $digital = (int) ($digitalVotes[$candidate->uuid] ?? 0);
    //                                 $manual = (int) ($manualVotes[$candidate->id] ?? 0); // manual votes
    //                                 $totalVotes = $digital + $manual;

    //                                 return [
    //                                     'id' => $candidate->id,
    //                                     'uuid' => $candidate->uuid,
    //                                     'name' => $candidate->name,
    //                                     'code' => $candidate->code,
    //                                     'photo_url' => $candidate->photo_url,
    //                                     'digital_votes' => $digital,   // digital votes
    //                                     'manual_votes' => $manual,     // manual votes
    //                                     'total_votes' => $totalVotes,        // total votes
    //                                 ];
    //                             })->values(),
    //                     ];
    //                 })->values();

    //             return [
    //                 'panel_id' => $panel->id,
    //                 'panel_name' => $panel->name,
    //                 'panel_code' => $panel->code ?? null,
    //                 'candidate_types' => $candidateTypes,
    //             ];
    //         });

    //         return response()->json([
    //             'success' => true,
    //             'message' => 'Candidates fetched per panel and type successfully.',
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

    public function electionCandidatesVoteCount(Request $request)
    {
        try {
            $perPage = $request->get('per_page', 100);
            $search = $request->get('search', '');

            // Load candidate manualVotes so we can sum them later
            $panels = Panel::with([
                'candidates.candidateType',
                'candidates.manualVotes'
            ])->paginate($perPage);

            $allCandidateUuids = $panels->flatMap(fn($panel) => $panel->candidates->pluck('uuid'))->toArray();

            // DIGITAL votes from second DB (UUID-based)
            $digitalVotes = VoteTransaction::select('candidate_id', DB::raw('COUNT(*) as total_votes'))
                ->whereIn('candidate_id', $allCandidateUuids)
                ->groupBy('candidate_id')
                ->pluck('total_votes', 'candidate_id')
                ->toArray();

            // TRANSFORM
            $result = $panels->through(function ($panel) use ($search, $digitalVotes) {

                $filteredCandidates = $panel->candidates->filter(function ($candidate) use ($search) {
                    if (!$search) return true;

                    return str_contains(strtolower($candidate->name), strtolower($search))
                        || str_contains(strtolower($candidate->uuid), strtolower($search))
                        || str_contains(strtolower($candidate->code), strtolower($search))
                        || str_contains(strtolower(optional($candidate->candidateType)->name), strtolower($search));
                });

                $candidateTypes = $filteredCandidates
                    ->groupBy(fn($candidate) => optional($candidate->candidateType)->id ?? 0)
                    ->sortKeys()
                    ->map(function ($candidates, $typeId) use ($digitalVotes) {

                        $typeName = optional($candidates->first()->candidateType)->name ?? 'Uncategorized';

                        return [
                            'candidate_type_id' => $typeId,
                            'candidate_type_name' => $typeName,
                            'candidates' => $candidates
                                ->sortBy('id')
                                ->map(function ($candidate) use ($digitalVotes) {

                                    // DIGITAL
                                    $digital = (int) ($digitalVotes[$candidate->uuid] ?? 0);

                                    // MANUAL — from relationship (CORRECT)
                                    $manual = (int) $candidate->manualVotes->sum('vote_count');

                                    return [
                                        'id' => $candidate->id,
                                        'uuid' => $candidate->uuid,
                                        'name' => $candidate->name,
                                        'code' => $candidate->code,
                                        'photo_url' => $candidate->photo_url,
                                        'digital_votes' => $digital,
                                        'manual_votes' => $manual,
                                        'total_votes' => $digital + $manual,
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
                'message' => 'Candidates fetched successfully.',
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
                'message' => 'Error fetching candidates.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

     public function countVotesByBallot(Request $request)
    {
        try {
            $ballotId = $request->input('ballot_id');

            if (! $ballotId) {
                return response()->json([
                    'success' => false,
                    'message' => 'ballot_id is required.',
                ], 400);
            }

            // Step 1️⃣: Find the 8-digit secret key record by ballot_id
            $ballot = VoterSecretKeysEight::where('secret_key', $ballotId)->first();

            if (! $ballot) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid ballot ID. Ballot not found.',
                ], 404);
            }

            // Step 2️⃣: Get the corresponding voter_id
            $voterId = $ballot->voter_id;

            // Step 3️⃣: Fetch votes cast by this voter
            $votes = VoteTransaction::where('voter_id', $voterId)->get();

            if ($votes->isEmpty()) {
                return response()->json([
                    'success' => true,
                    'message' => 'No votes found for this ballot.',
                    'data' => [],
                ], 200);
            }

            // Step 4️⃣: Group or return the votes
            $voteData = $votes->map(function ($vote) {
                return [
                    'election_id' => $vote->election_id,
                    'candidate_id' => $vote->candidate_id,
                    'device_id' => $vote->device_id,
                    'booth_id' => $vote->booth_id ?? null,
                    'cast_time' => $vote->cast_time,
                ];
            });

            return response()->json([
                'success' => true,
                'message' => 'Votes fetched successfully for this ballot.',
                'data' => $voteData,
            ], 200);
        } catch (\Throwable $e) {
            Log::error('Vote count by ballot error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'An internal error occurred while fetching ballot votes.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
    
    // public function electionCandidatesVoteCount1(Request $request)
    // {
    //     try {
    //         $perPage = $request->get('per_page', 100);
    //         $search = $request->get('search', '');

    //         $panels = Panel::with(['candidates.candidateType'])->paginate($perPage);

    //         $allCandidateUuids = $panels->flatMap(fn($panel) => $panel->candidates->pluck('uuid'))->toArray();
    //         $allCandidateIds = $panels->flatMap(fn($panel) => $panel->candidates->pluck('id'))->toArray();

    //         // 🔹 Fetch digital votes from SECOND DB
    //         $digitalVotes = VoteTransaction::select('candidate_id', DB::raw('COUNT(*) as total_votes'))
    //             ->whereIn('candidate_id', $allCandidateUuids)
    //             ->groupBy('candidate_id')
    //             ->pluck('total_votes', 'candidate_id')
    //             ->toArray();

    //         // 🔹 Fetch manual votes from local DB
    //         $manualVotes = VoteTransactionsManual::select('candidate_id', DB::raw('COUNT(*) as total'))
    //             ->whereIn('candidate_id', $allCandidateIds)
    //             ->groupBy('candidate_id')
    //             ->pluck('total', 'candidate_id')
    //             ->toArray();

    //         // 🔹 Transform result
    //         $result = $panels->through(function ($panel) use ($search, $digitalVotes, $manualVotes) {
    //             $filteredCandidates = $panel->candidates->filter(function ($candidate) use ($search) {
    //                 if (!$search) return true;

    //                 return str_contains(strtolower($candidate->name), strtolower($search))
    //                     || str_contains(strtolower($candidate->uuid), strtolower($search))
    //                     || str_contains(strtolower($candidate->code), strtolower($search))
    //                     || str_contains(strtolower(optional($candidate->candidateType)->name), strtolower($search));
    //             });

    //             $candidateTypes = $filteredCandidates
    //                 ->groupBy(fn($candidate) => optional($candidate->candidateType)->id ?? 0)
    //                 ->sortKeys()
    //                 ->map(function ($candidates, $typeId) use ($digitalVotes, $manualVotes) {
    //                     $typeName = optional($candidates->first()->candidateType)->name ?? 'Uncategorized';

    //                     return [
    //                         'candidate_type_id' => $typeId,
    //                         'candidate_type_name' => $typeName,
    //                         'candidates' => $candidates
    //                             ->sortBy('id')
    //                             ->map(function ($candidate) use ($digitalVotes, $manualVotes) {
    //                                 $digital = (int) ($digitalVotes[$candidate->uuid] ?? 0);
    //                                 $manual = (int) ($manualVotes[$candidate->id] ?? 0);
    //                                 $totalVotes = $digital + $manual;

    //                                 return [
    //                                     'id' => $candidate->id,
    //                                     'uuid' => $candidate->uuid,
    //                                     'name' => $candidate->name,
    //                                     'code' => $candidate->code,
    //                                     'photo_url' => $candidate->photo_url,
    //                                     'digital_votes' => $digital,
    //                                     'manual_votes' => $manual,
    //                                     'total_votes' => $totalVotes,
    //                                 ];
    //                             })->values(),
    //                     ];
    //                 })->values();

    //             return [
    //                 'panel_id' => $panel->id,
    //                 'panel_name' => $panel->name,
    //                 'panel_code' => $panel->code ?? null,
    //                 'candidate_types' => $candidateTypes,
    //             ];
    //         });

    //         return response()->json([
    //             'success' => true,
    //             'message' => 'Candidates fetched successfully.',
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
    //             'message' => 'Error fetching candidates.',
    //             'error' => $e->getMessage()
    //         ], 500);
    //     }
    // }

}