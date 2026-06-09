<?php

namespace App\Http\Responses;

use Illuminate\Http\JsonResponse;
use App\Http\Enums\SystemMessages;
use Illuminate\Http\Response;
use App\Models\RoleHasPermission;
use Spatie\Activitylog\Facades\Activity;
use Tymon\JWTAuth\Facades\JWTAuth;
use Illuminate\Support\Facades\Log;


class RoleHasPermissionResponseHandler
{
    public static function sendFetchedResponse($roleHasPermission): JsonResponse
    {

        return response()->json([
            'data' => $roleHasPermission,
            'message' => SystemMessages::ROLEHASPERMISSION_FETCHED_SUCCESS->value,
            'status' => 'success',
            'code' => Response::HTTP_OK,
        ], Response::HTTP_OK);
    }

    public static function sendCreatedResponse($roleHasPermission): JsonResponse
    {
        self::logActivity('created', $roleHasPermission);

        return response()->json([
            'data' => $roleHasPermission,
            'message' => SystemMessages::ROLEHASPERMISSION_CREATED_SUCCESS->value,
            'status' => 'success',
            'code' => Response::HTTP_CREATED,
        ], Response::HTTP_CREATED);
    }

    public static function sendUpdatedResponse(RoleHasPermission $roleHasPermission, $oldData): JsonResponse
    {
        self::logActivity('updated', $roleHasPermission, $oldData);

        return response()->json([
            'data' => $roleHasPermission,
            'message' => SystemMessages::ROLEHASPERMISSION_UPDATED_SUCCESS->value,
            'status' => 'success',
            'code' => Response::HTTP_OK,
        ], Response::HTTP_OK);
    }

    public static function sendNotFoundResponse(): JsonResponse
    {
        return response()->json([
            'message' => SystemMessages::ROLEHASPERMISSION_NOT_FOUND->value,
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

    public static function sendDeletedResponse(RoleHasPermission $roleHasPermission): JsonResponse
    {
        self::logActivity('deleted', $roleHasPermission);

        return response()->json([
            'data' => $roleHasPermission,
            'message' => SystemMessages::ROLEHASPERMISSION_DELETED_SUCCESS->value,
            'status' => 'success',
            'code' => Response::HTTP_OK,
        ], Response::HTTP_OK);
    }

    private static function logActivity(string $action, $roleHasPermission, $oldData = null)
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
                'attributes' => $roleHasPermission->getAttributes(), // New data
            ];

            if ($oldData) {
                $properties['old'] = $oldData; // Include old data if provided
            }

            activity()
                ->performedOn($roleHasPermission)
                ->causedBy($user)
                ->withProperties($properties)
                ->useLog($action)
                ->event($event)
                ->log(class_basename($roleHasPermission) . " {$action}")
            ;
        } catch (\Exception $e) {
            // Handle logging errors (e.g., no user, invalid token)
            Log::error("Activity log failed: " . $e->getMessage());
        }
    }
}
