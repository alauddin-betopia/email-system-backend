<?php

namespace App\Http\Responses;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;

class EmailSummaryResponseHandler
{
    public static function sendSummaryResponse(string $summary, ?int $emailId = null): JsonResponse
    {
        return response()->json([
            'data' => [
                'summary' => $summary,
                'email_id' => $emailId,
            ],
            'message' => 'Email summarized successfully',
            'status' => 'success',
            'code' => Response::HTTP_OK,
        ], Response::HTTP_OK);
    }

    public static function sendErrorResponse(string $message, int $code = Response::HTTP_BAD_REQUEST): JsonResponse
    {
        return response()->json([
            'message' => $message,
            'status' => 'error',
            'code' => $code,
        ], $code);
    }
}
