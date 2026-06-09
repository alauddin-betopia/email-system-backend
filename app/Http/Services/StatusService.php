<?php

namespace App\Http\Services;

use App\Models\VoterSecretKeysSix;
use App\Models\VoterSecretKeysEight;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class StatusService
{

    /**
     * Activate 6-digit secret key by UUID
     */
    public function activateSixDigitKey(string $uuid)
    {
        $key = VoterSecretKeysSix::where('voter_id', $uuid)->first();

        if (! $key) {
            return ['status' => false, 'message' => '6-digit secret key not found.'];
        }

        if ($key->secret_key_status) {
            return ['status' => false, 'message' => '6-digit key already activated.'];
        }

        $key->secret_key_status = true;
        $key->activated_by = Auth::id() ?? null;
        $key->used_at = now();
        $key->save();

        return ['status' => true, 'message' => '6-digit secret key activated successfully.'];
    }

    /**
     * Activate 8-digit secret key by UUID
     */
    public function activateEightDigitKey(string $uuid)
    {
        $key = VoterSecretKeysEight::where('voter_id', $uuid)->first();

        if (! $key) {
            return ['status' => false, 'message' => '8-digit secret key not found.'];
        }

        if ($key->vote_status) {
            return ['status' => false, 'message' => '8-digit key already activated.'];
        }

        $key->vote_status = true;
        $key->used_at = now();
        $key->save();

        return ['status' => true, 'message' => '8-digit secret key activated successfully.'];
    }

    public function toggleSixDigitKey(array $data): array
    {
        try {
            $key = VoterSecretKeysSix::where('voter_id', $data['uuid'])->first();

            if (! $key) {
                return ['status' => false, 'message' => '6-digit secret key not found.'];
            }

            $key->secret_key_status = $data['status'];
            $key->activated_by = $data['user_id'];
            $key->used_at = $data['status'] ? now() : null;
            $key->save();


            return [
                'status' => true,
                'message' => $data['status']
                    ? '6-digit secret key activated.'
                    : '6-digit secret key deactivated.',
            ];
        } catch (\Throwable $th) {
            Log::error('Error toggling 6-digit key', ['error' => $th->getMessage()]);
            return ['status' => false, 'message' => 'An error occurred while toggling 6-digit key.'];
        }
    }


    /**
     * Toggle activation status for 8-digit secret key
     */
     public function toggleEightDigitKeyPrintToggle(array $data): array
    {
        try {
            $key = VoterSecretKeysEight::where('voter_id', $data['uuid'])->first();

            if (! $key) {
                return [
                    'status' => false,
                    'message' => '8-digit secret key not found.',
                ];
            }

            $key->ballot_print_status = $data['status'];
            // $key->activated_by = $data['user_id'];
            $key->used_at = now() ?? null;
            $key->save();

            return [
                'status' => true,
                'message' => $data['status']
                    ? '8-digit secret key activated.'
                    : '8-digit secret key deactivated.',
            ];
        } catch (\Throwable $th) {
           \Log::error('Error toggling 8-digit key', ['error' => $th->getMessage()]);
            return [
                'status' => false,
                'message' => 'An error occurred while toggling 8-digit key.',
                'error' => $th->getMessage(),
            ];
        }
    }

    /**
     * Set ballot_print_status (true/false) for an 8-digit voter secret key.
     */
    public function setBallotPrintToggle(array $data)
    {
        // Validate input here (Service-level validation)
        $validator = Validator::make($data, [
            'uuid' => 'required|uuid',
            'ballot_print_status' => 'required|boolean',
            "device" => 'required'
        ]);

        if ($validator->fails()) {
            return [
                'status' => false,
                'message' => $validator->errors()->first(),
            ];
        }

        $key = VoterSecretKeysEight::where('voter_id', $data['uuid'])->first();

        if (! $key) {
            return ['status' => false, 'message' => '8-digit secret key not found.'];
        }

        // Optional: prevent printing after vote has been cast
        if ($key->vote_status && $data['ballot_print_status'] === true) {
            return [
                'status' => false,
                'message' => 'Cannot print ballot after vote is cast.'
            ];
        }

        $key->ballot_print_status = (bool) $data['ballot_print_status'];

        // Optional: mark printed time if true
        if ($key->ballot_print_status && !$key->used_at) {
            $key->used_at = now();
        }

        $key->save();

        return [
            'status' => true,
            'message' => 'Ballot print status updated successfully.',
            'data' => [
                'uuid' => $key->uuid,
                'ballot_print_status' => (bool) $key->ballot_print_status,
            ]
        ];
    }


    public function getAllStatusByVoterId(string $voterId)
    {
        try {
            
            // Fetch the six-digit secret key record
            $sixKey = VoterSecretKeysSix::where('voter_id', $voterId)->first();

            if (! $sixKey) {
                return [
                    'status' => false,
                    'message' => '6-digit secret key not found.',
                ];
            }                        
            
            // Fetch the eight-digit secret key record
            $eightKey = VoterSecretKeysEight::where('voter_id', $voterId)->first();

            if (! $eightKey) {
                return [
                    'status' => false,
                    'message' => '8-digit secret key not found.',
                ];
            }
            
        
            // Build a structured response with clear status indicators
            $data = [
                'voter_id' => $voterId,
                'six_digit_key' =>  [
                    'secret_key' => $sixKey->secret_key,
                    'status' => (bool) $sixKey->secret_key_status,
                    'activated_by' => $sixKey->activated_by,
                    'booth_id' => $sixKey->booth_id,
                    'device_id' => $sixKey->device_id,
                    'used_at' => $sixKey->used_at,
                    'created_at' => $sixKey->created_at,
                    'updated_at' => $sixKey->updated_at,
                ],

                'eight_digit_key' => $eightKey ? [
                    'secret_key' => $eightKey->secret_key,
                    'vote_status' => (bool) $eightKey->vote_status,
                    'ballot_print_status' => (bool) $eightKey->ballot_print_status,
                    'used_at' => $eightKey->used_at,
                    'expires_at' => $eightKey->expires_at,
                    'created_at' => $eightKey->created_at,
                    'updated_at' => $eightKey->updated_at,
                ] : null,
            ];

            return response()->json([
                'success' => true,
                'message' => 'Voter secret key statuses fetched successfully.',
                'data' => $data,
            ], 200);

        } catch (\Throwable $e) {
            \Log::error('Error fetching voter key status', [
                'voter_id' => $voterId,
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch voter secret key statuses.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

}
