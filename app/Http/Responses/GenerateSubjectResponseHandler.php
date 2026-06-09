<?php

namespace App\Http\Responses;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;

class GenerateSubjectResponseHandler
{
    public static function sendSubjectResponse(string $subject): JsonResponse
    {
        return response()->json([
            'data' => [
                'subject' => $subject,
            ],
            'message' => 'Subject generated successfully',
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
