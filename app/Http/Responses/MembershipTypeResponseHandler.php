<?php

namespace App\Http\Responses;

use Illuminate\Http\JsonResponse;
use App\Http\Enums\SystemMessages;
use Illuminate\Http\Response;
use App\Models\MembershipType;
use Tymon\JWTAuth\Facades\JWTAuth;

use Illuminate\Support\Facades\Log;
class MembershipTypeResponseHandler
{
    public static function sendFetchedResponse($data): JsonResponse
    {
        return response()->json([
            'data' => $data,
            'message' => SystemMessages::MEMBERSHIPTYPE_FETCHED_SUCCESS->value,
            'status' => 'success',
            'code' => Response::HTTP_OK,
        ], Response::HTTP_OK);
    }

    public static function sendCreatedResponse(MembershipType $membershipType): JsonResponse
    {
        self::logActivity('created', $membershipType);
        return response()->json([
            'data' => $membershipType,
            'message' => SystemMessages::MEMBERSHIPTYPE_CREATED_SUCCESS->value,
            'status' => 'success',
            'code' => Response::HTTP_CREATED,
        ], Response::HTTP_CREATED);
    }

    public static function sendUpdatedResponse(MembershipType $membershipType): JsonResponse
    {
        self::logActivity('updated', $membershipType);
        return response()->json([
            'data' => $membershipType,
            'message' => SystemMessages::MEMBERSHIPTYPE_UPDATED_SUCCESS->value,
            'status' => 'success',
            'code' => Response::HTTP_OK,
        ], Response::HTTP_OK);
    }

    public static function sendNotFoundResponse(): JsonResponse
    {
        return response()->json([
            'message' => SystemMessages::MEMBERSHIPTYPE_NOT_FOUND->value,
            'status' => 'error',
            'code' => Response::HTTP_NOT_FOUND,
        ], Response::HTTP_NOT_FOUND);
    }

    public static function sendErrorResponse(string $message, int $code = Response::HTTP_BAD_REQUEST): JsonResponse
    {
        return response()->json([
            'message' => $message,
            'status' => 'error',
            'code' => $code,
        ], $code);
    }

    public static function sendDeletedResponse(MembershipType $membershipType): JsonResponse
    {
        self::logActivity('deleted', $membershipType);

        return response()->json([
            'data' => $membershipType,
            'message' => SystemMessages::MEMBERSHIPTYPE_DELETED_SUCCESS->value,
            'status' => 'success',
            'code' => Response::HTTP_OK,
        ], Response::HTTP_OK);
    }

    private static function logActivity(string $action, $var, $oldData = null)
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
                'ip' => request()->header('X-Forwarded-For') ?: request()->ip(), // Client IP address
                'user_agent' => request()->header('User-Agent'), // Device/browser info
                'attributes' => $var->getAttributes(), // New data
            ];

            if ($oldData) {
                $properties['old'] = $oldData; // Include old data if provided
            }

            activity()
                ->performedOn($var)
                ->causedBy($user)
                ->withProperties($properties)
                ->useLog($action)
                ->event($event)
                ->log(class_basename($var) . " {$action}");
        } catch (\Exception $e) {
            // Handle logging errors (e.g., no user, invalid token)
            Log::error("Activity log failed: " . $e->getMessage());
        }
    }
}