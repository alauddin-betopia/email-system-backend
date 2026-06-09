<?php

namespace App\Http\Controllers;

use App\Services\FirebaseService;
use Illuminate\Http\Request;

class FirebaseController extends Controller
{
    protected $firebase;


    public function __construct(FirebaseService $firebase)
    {
        $this->firebase = $firebase;
    }

    /**
     * TEST FIREBASE CONNECTION
     */
    public function checkConnection()
    {
        try {
            $db = $this->firebase->getDatabase();

            $prefix = env('APP_ENV') === 'production' ? 'production' : 'staging';

            $reference = $db->getReference("$prefix/test/connection");
            $reference->set([
                'status' => 'connected',
                'time'   => now()->toDateTimeString(),
            ]);

            $data = $reference->getValue();

            return response()->json([
                'message' => 'Firebase connection successful 🎉',
                'data'    => $data,
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'message' => 'Firebase connection failed ❌',
                'error'   => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * INCREMENT DIGITAL VOTE
     */
    public function incrementDigitalVote(Request $request)
    {
        $prefix = env('APP_ENV') === 'production' ? 'production' : 'staging';

        $path = "$prefix/dashboard/votingCounts/castedVotes";

        $this->firebase->incrementCount($path, (int) ($request->vote_count ?? 1));

        return response()->json([
            'success' => true,
            'message' => 'Digital vote count incremented successfully'
        ]);
    }

    /**
     * RESET ALL CANDIDATES
     */
    public function resetAllCandidates(Request $request)
    {
        $prefix = env('APP_ENV') === 'production' ? 'production' : 'staging';

        $this->firebase->resetAllCandidates($prefix);

        return response()->json([
            'success' => true,
            'message' => 'All candidates reset to 0 successfully'
        ]);
    }

    /**
     * RESET SINGLE CANDIDATE
     */
    public function resetCandidate(Request $request)
    {
        $prefix = env('APP_ENV') === 'production' ? 'production' : 'staging';

        $this->firebase->resetCandidate($request->candidate_id, $prefix);

        return response()->json([
            'success' => true,
            'message' => 'Candidate reset to 0 successfully'
        ]);
    }

    /**
     * SYNC SIX DIGIT SECRET KEY ACTIVATION
     */
    public function syncSixDigitKey(Request $request)
    {
        $request->validate([
            'uuid'              => 'required|uuid',
            'activated_by'      => 'required|integer',
            'secret_key_status' => 'required|boolean',
        ]);

        try {
            $prefix = env('APP_ENV') === 'production' ? 'production' : 'staging';

            // If activated -> increment Firebase counter
            if ($request->secret_key_status === true) {
                $this->firebase->incrementCount("$prefix/dashboard/votingCounts/6DigitSecretKeysActivated");
            }

            \Log::info('✅ Six-digit key synced to Firebase successfully', [
                'uuid'         => $request->uuid,
                'activated_by' => $request->activated_by,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Six-digit key sync successful.',
            ]);
        } catch (\Throwable $e) {

            \Log::error('❌ Firebase sync error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Failed to sync six-digit key.',
                'error'   => $e->getMessage(),
            ], 500);
        }
    }

    
    // public function __construct(FirebaseService $firebase)
    // {
    //     $this->firebase = $firebase;
    // }

    // public function checkConnection()
    // {
    //     try {
    //         $db = $this->firebase->getDatabase();
    //         $reference = $db->getReference('test/connection');
    //         $reference->set([
    //             'status' => 'connected',
    //             'time' => now()->toDateTimeString(),
    //         ]);

    //         $data = $reference->getValue();

    //         return response()->json([
    //             'message' => 'Firebase connection successful 🎉',
    //             'data' => $data,
    //         ]);
    //     } catch (\Throwable $e) {
    //         return response()->json([
    //             'message' => 'Firebase connection failed ❌',
    //             'error' => $e->getMessage(),
    //         ], 500);
    //     }
    // }

    // public function incrementDigitalVote(Request $request)
    // {
    //     $firebase = new FirebaseService();
    //     $path = "dashboard/votingCounts/castedVotes"; // digital votes
    //     $firebase->incrementCount($path, (int) ($request->vote_count ?? 1));

    //     return response()->json([
    //         'success' => true,
    //         'message' => 'Digital vote count incremented successfully'
    //     ]);
    // }


    // public function resetAllCandidates(Request $request)
    // {
    //     $firebase = new FirebaseService();
    //     $firebase->resetAllCandidates();

    //     return response()->json([
    //         'success' => true,
    //         'message' => 'All candidates reset to 0 successfully'
    //     ]);
    // }

    // public function resetCandidate(Request $request)
    // {
    //     $firebase = new FirebaseService();
    //     $firebase->resetCandidate($request->candidate_id);

    //     return response()->json([
    //         'success' => true,
    //         'message' => 'Candidate reset to 0 successfully'
    //     ]);
    // }

    //  /**
    //  * Handle incoming sync request from S2
    //  */
    // public function syncSixDigitKey(Request $request)
    // {
    //     $request->validate([
    //         'uuid' => 'required|uuid',
    //         'activated_by' => 'required|integer',
    //         'secret_key_status' => 'required|boolean',
    //     ]);

    //     try {
    //         // ✅ Update Firebase count
    //         if ($request->secret_key_status === true) {
    //             $this->firebase->incrementCount('dashboard/votingCounts/6DigitSecretKeysActivated');
    //         }

    //         \Log::info('✅ Six-digit key synced to Firebase successfully', [
    //             'uuid' => $request->uuid,
    //             'activated_by' => $request->activated_by,
    //         ]);

    //         return response()->json([
    //             'success' => true,
    //             'message' => 'Six-digit key sync successful.',
    //         ]);
    //     } catch (\Throwable $e) {
    //         \Log::error('❌ Firebase sync error: ' . $e->getMessage());

    //         return response()->json([
    //             'success' => false,
    //             'message' => 'Failed to sync six-digit key.',
    //             'error' => $e->getMessage(),
    //         ], 500);
    //     }
    // }
    
}
