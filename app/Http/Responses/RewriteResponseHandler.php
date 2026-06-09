<?php

namespace App\Http\Responses;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;

class RewriteResponseHandler
{
    public static function sendRewriteResponse(string $rewrittenText): JsonResponse
    {
        return response()->json([
            'data' => [
                'rewritten_text' => $rewrittenText,
            ],
            'message' => 'Text rewritten successfully',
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
