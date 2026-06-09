<?php

namespace App\Http\Responses;

use Illuminate\Http\JsonResponse;
use App\Http\Enums\SystemMessages;
use Illuminate\Http\Response;
use App\Models\SettingSmtp;

class SettingSmtpResponseHandler
{
    public static function sendFetchedResponse($data): JsonResponse
    {
        return response()->json([
            'data' => $data,
            'message' => SystemMessages::SETTINGSMTP_FETCHED_SUCCESS->value,
            'status' => 'success',
            'code' => Response::HTTP_OK,
        ], Response::HTTP_OK);
    }

    public static function sendCreatedResponse(SettingSmtp $settingSmtp): JsonResponse
    {
        return response()->json([
            'data' => $settingSmtp,
            'message' => SystemMessages::SETTINGSMTP_CREATED_SUCCESS->value,
            'status' => 'success',
            'code' => Response::HTTP_CREATED,
        ], Response::HTTP_CREATED);
    }

    public static function sendUpdatedResponse(SettingSmtp $settingSmtp): JsonResponse
    {
        return response()->json([
            'data' => $settingSmtp,
            'message' => SystemMessages::SETTINGSMTP_UPDATED_SUCCESS->value,
            'status' => 'success',
            'code' => Response::HTTP_OK,
        ], Response::HTTP_OK);
    }

    public static function sendNotFoundResponse(): JsonResponse
    {
        return response()->json([
            'message' => SystemMessages::SETTINGSMTP_NOT_FOUND->value,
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

    public static function sendDeletedResponse(SettingSmtp $settingSmtp): JsonResponse
    {
        return response()->json([
            'data' => $settingSmtp,
            'message' => SystemMessages::SETTINGSMTP_DELETED_SUCCESS->value,
            'status' => 'success',
            'code' => Response::HTTP_OK,
        ], Response::HTTP_OK);
    }
}