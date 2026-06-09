<?php

namespace App\Http\Responses;

use Illuminate\Http\JsonResponse;
use App\Http\Enums\SystemMessages;
use Illuminate\Http\Response;


class SecretKeysActivityLogResponseHandler
{
    public static function sendFetchedResponse($paginatedData): JsonResponse
    {
        return response()->json([
            'data' => $paginatedData->items(),  // The actual logs
            'total' => $paginatedData->total(),  // Total number of logs
            'per_page' => $paginatedData->perPage(),  // Number of records per page
            'current_page' => $paginatedData->currentPage(),  // Current page
            'last_page' => $paginatedData->lastPage(),  // Last page number
            'message' => SystemMessages::ACTIVITYLOG_FETCHED_SUCCESS->value,
            'status' => 'success',
            'code' => Response::HTTP_OK,
        ], Response::HTTP_OK);
    }

    public static function sendNotFoundResponse(): JsonResponse
    {
        return response()->json([
            'message' => SystemMessages::ACTIVITYLOG_NOT_FOUND->value,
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

    public static function sendSecretKeySixResponse()
    {
        return response()->json([
            'data' => [],
            'message' => SystemMessages::SIX_SECRET_KEY_CREATED->value,
            'status' => 'success',
            'code' => Response::HTTP_CREATED,
        ], Response::HTTP_CREATED);
    }
    public static function sendSecretKeyEightResponse()
    {
        return response()->json([
            'data' => [],
            'message' => SystemMessages::EIGHT_SECRET_KEY_CREATED->value,
            'status' => 'success',
            'code' => Response::HTTP_CREATED,
        ], Response::HTTP_CREATED);
    }


}
