<?php

namespace App\Http\Responses;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;

class ComposeResponseHandler
{
    public static function sendComposeResponse(string $emailContent): JsonResponse
    {
        return response()->json([
            'data' => [
                'email_content' => $emailContent,
            ],
            'message' => 'Email composed successfully',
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
