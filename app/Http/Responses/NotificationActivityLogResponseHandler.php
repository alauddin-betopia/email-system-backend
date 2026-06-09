<?php

namespace App\Http\Responses;

use Illuminate\Http\JsonResponse;
use App\Http\Enums\SystemMessages;
use Illuminate\Http\Response;
use App\Models\NotificationActivityLog;
use Spatie\Activitylog\Facades\Activity;
use Tymon\JWTAuth\Facades\JWTAuth;
use Illuminate\Support\Facades\Log;

class NotificationActivityLogResponseHandler
{
    public static function sendFetchedResponse($smsRecipient): JsonResponse
    {

        return response()->json([
            'data' => $smsRecipient,
            'message' => SystemMessages::NOTIFICATIONACTIVITYLOG_FETCHED_SUCCESS->value,
            'status' => 'success',
            'code' => Response::HTTP_OK,
        ], Response::HTTP_OK);
    }


    public static function sendNotFoundResponse(): JsonResponse
    {
        return response()->json([
            'message' => SystemMessages::NOTIFICATIONACTIVITYLOG_NOT_FOUND->value,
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



    private static function logActivity(string $action, $smsRecipient, $oldData = null)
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
                'attributes' => $smsRecipient->getAttributes(), // New data
            ];

            if ($oldData) {
                $properties['old'] = $oldData; // Include old data if provided
            }

            activity()
                ->performedOn($smsRecipient)
                ->causedBy($user)
                ->withProperties($properties)
                ->useLog($action)
                ->event($event)
                ->log(class_basename($smsRecipient) . " {$action}")
            ;
        } catch (\Exception $e) {
            // Handle logging errors (e.g., no user, invalid token)
            Log::error("Activity log failed: " . $e->getMessage());
        }
    }
}
