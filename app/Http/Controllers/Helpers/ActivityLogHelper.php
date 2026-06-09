<?php

namespace App\Http\Responses;

use Illuminate\Http\JsonResponse;
use App\Http\Enums\SystemMessages;
use Illuminate\Http\Response;
use App\Models\User;

use Tymon\JWTAuth\Facades\JWTAuth;
use Illuminate\Support\Facades\Log;

class UserResponseHandler
{
    
    private static function logActivity(string $action, $unit, $oldData = null)
    {

        try {
            $user = JWTAuth::parseToken()->authenticate(); // Retrieve the user from the token
            $event = '';
            if ($action == 'updated') {
                $event = 'updated';
            } elseif ($action == 'created') {
                $event = 'created';
            } elseif ($action == 'deleted') {
                $event = 'deleted';
            } else {
                $event = 'status';
            }
            $properties = [
                'attributes' => $unit->getAttributes(), // New data
            ];

            if ($oldData) {
                $properties['old'] = $oldData; // Include old data if provided
            }

            activity()
                ->performedOn($unit)
                ->causedBy($user)
                ->withProperties($properties)
                ->useLog($action)
                ->event($event)
                ->log(class_basename($unit) . " {$action}");
        } catch (\Exception $e) {
            // Handle logging errors (e.g., no user, invalid token)
            Log::error("Activity log failed: " . $e->getMessage());
        }
    }
    
    // public static function sendFetchedResponse($user): JsonResponse
    // {
    //     return response()->json([
    //         'data' => $user,
    //         'message' => SystemMessages::USER_FETCHED_SUCCESS->value,
    //         'status' => 'success',
    //         'code' => Response::HTTP_OK,
    //     ], Response::HTTP_OK);
    // }

    // public static function sendCreatedResponse($user): JsonResponse
    // {
    //     self::logActivity('created', $user);

    //     return response()->json([
    //         'data' => $user,
    //         'message' => SystemMessages::USER_CREATED_SUCCESS->value,
    //         'status' => 'success',
    //         'code' => Response::HTTP_CREATED,
    //     ], Response::HTTP_CREATED);
    // }

    // public static function sendUpdatedResponse(User $user, $oldData): JsonResponse
    // {
    //     self::logActivity('updated', $user, $oldData);

    //     return response()->json([
    //         'data' => $user,
    //         'message' => SystemMessages::USER_UPDATED_SUCCESS->value,
    //         'status' => 'success',
    //         'code' => Response::HTTP_OK,
    //     ], Response::HTTP_OK);
    // }

    // public static function sendNotFoundResponse(): JsonResponse
    // {
    //     return response()->json([
    //         'message' => SystemMessages::USER_NOT_FOUND->value,
    //         'status' => 'error',
    //         'code' => Response::HTTP_NOT_FOUND,
    //     ], Response::HTTP_NOT_FOUND);
    // }

    // public static function sendErrorResponse(string $message, int $code = Response::HTTP_BAD_REQUEST): JsonResponse
    // {
    //     return response()->json([
    //         'message' => $message,
    //         'status' => 'error',
    //         'code' => $code,
    //     ], $code);
    // }


    // public static function sendDeletedResponse(User $user): JsonResponse
    // {
    //     self::logActivity('deleted', $user);

    //     return response()->json([
    //         'data' => $user,
    //         'message' => SystemMessages::USER_DELETED_SUCCESS->value,
    //         'status' => 'success',
    //         'code' => Response::HTTP_OK,
    //     ], Response::HTTP_OK);
    // }

}
