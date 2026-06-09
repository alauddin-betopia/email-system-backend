<?php

namespace App\Http\Responses;

use Illuminate\Http\JsonResponse;
use App\Http\Enums\SystemMessages;
use Illuminate\Http\Response;
use App\Models\BatchImportDetail;

class BatchImportDetailResponseHandler
{
    public static function sendFetchedResponse($data): JsonResponse
    {
        return response()->json([
            'data' => $data,
            'message' => SystemMessages::BATCHIMPORTDETAIL_FETCHED_SUCCESS->value,
            'status' => 'success',
            'code' => Response::HTTP_OK,
        ], Response::HTTP_OK);
    }

    public static function sendCreatedResponse(BatchImportDetail $batchImportDetail): JsonResponse
    {
        return response()->json([
            'data' => $batchImportDetail,
            'message' => SystemMessages::BATCHIMPORTDETAIL_CREATED_SUCCESS->value,
            'status' => 'success',
            'code' => Response::HTTP_CREATED,
        ], Response::HTTP_CREATED);
    }

    public static function sendUpdatedResponse(BatchImportDetail $batchImportDetail): JsonResponse
    {
        return response()->json([
            'data' => $batchImportDetail,
            'message' => SystemMessages::BATCHIMPORTDETAIL_UPDATED_SUCCESS->value,
            'status' => 'success',
            'code' => Response::HTTP_OK,
        ], Response::HTTP_OK);
    }

    public static function sendNotFoundResponse(): JsonResponse
    {
        return response()->json([
            'message' => SystemMessages::BATCHIMPORTDETAIL_NOT_FOUND->value,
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

    public static function sendDeletedResponse(BatchImportDetail $batchImportDetail): JsonResponse
    {
        return response()->json([
            'data' => $batchImportDetail,
            'message' => SystemMessages::BATCHIMPORTDETAIL_DELETED_SUCCESS->value,
            'status' => 'success',
            'code' => Response::HTTP_OK,
        ], Response::HTTP_OK);
    }
}