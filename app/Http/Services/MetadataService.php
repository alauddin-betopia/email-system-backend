<?php

namespace App\Http\Services;

use App\Http\Enums\SystemMessages;
use App\Http\Requests\MetadataRequest;
use App\Http\Responses\MetadataResponseHandler;
use App\Models\Metadata;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Helpers\Helper;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;

class MetadataService
{
    public function create(MetadataRequest $request)
    {
        try {
            DB::beginTransaction();

            $metadata = new Metadata();
            $metadata->uuid = (string) Str::uuid();
            $metadata->model = $request->model ?? null;
            $metadata->model_id = $request->model_id ?? null;
            $metadata->field_name = $request->field_name ?? null;
            $metadata->field_value = $request->field_value ?? null;
            $metadata->scope = $request->scope ?? 'model';
            $metadata->applies_to = $request->applies_to ?? null;
            $metadata->override_behavior = $request->override_behavior ?? 'override';
            $metadata->valid_use_case = $request->valid_use_case ?? null;

            $metadata->save();

            // Example custom ID generation
            $metadata->code = Helper::generateFormattedID(strtoupper(substr('Metadata', 0, 4)), $metadata->id);
            $metadata->save();

            DB::commit();
            return MetadataResponseHandler::sendCreatedResponse($metadata);
        } catch (\Exception $e) {
            Log::error('Metadata creation error: ' . $e->getMessage());
            return MetadataResponseHandler::sendErrorResponse('An error occurred - ' . $e->getMessage());
        }
    }

    public function index(Request $request)
    {
        try {
            $perPage = $request->get('per_page', 10);
            $search = $request->get('search', '');

            $modelFilter = $request->get('model', null);
            $modelIdFilter = $request->get('model_id', null);

            $data = Metadata::when($search, function ($query, $search) {
                return $query->where('model', 'ILIKE', "%{$search}%")
                             ->orWhere('field_name', 'ILIKE', "%{$search}%")
                             ->orWhere('field_value', 'ILIKE', "%{$search}%")
                             ->orWhere('applies_to', 'ILIKE', "%{$search}%")
                             ->orWhere('code', 'ILIKE', "%{$search}%");
            })
            ->when($modelFilter, fn($q) => $q->where('model', $modelFilter))
            ->when(!is_null($modelIdFilter), fn($q) => $q->where('model_id', $modelIdFilter))
            ->paginate($perPage);

            return MetadataResponseHandler::sendFetchedResponse($data);
        } catch (\Exception $e) {
            Log::error('Metadata index error: ' . $e->getMessage());
            return MetadataResponseHandler::sendErrorResponse('An error occurred - ' . $e->getMessage());
        }
    }

    public function show($id)
    {
        try {
            $metadata = Metadata::find($id);
            if (!$metadata) {
                return MetadataResponseHandler::sendErrorResponse('Metadata not found');
            }
            return MetadataResponseHandler::sendFetchedResponse($metadata);
        } catch (\Exception $e) {
            return MetadataResponseHandler::sendErrorResponse('An error occurred');
        }
    }

    public function update(MetadataRequest $request, $id)
    {
        try {
            $metadata = Metadata::find($id);
            if (!$metadata) {
                return MetadataResponseHandler::sendErrorResponse('Metadata not found');
            }
            // --- Uniqueness check: model + model_id + field_name ---
            $newModel = $request->has('model') ? $request->model : $metadata->model;
            $newModelId = $request->has('model_id') ? $request->model_id : $metadata->model_id;
            $newFieldName = $request->has('field_name') ? $request->field_name : $metadata->field_name;

            if ($newFieldName) {
                $existing = Metadata::where('model', $newModel)
                                    ->where('model_id', $newModelId)
                                    ->where('field_name', $newFieldName)
                                    ->where('id', '!=', $id)
                                    ->whereNull('deleted_at')
                                    ->first();

                if ($existing) {
                    return MetadataResponseHandler::sendErrorResponse('The combination of model/model_id/field_name is already in use by another metadata record.');
                }
            }

            $metadata->model = $request->model ?? $metadata->model;
            $metadata->model_id = $request->model_id ?? $metadata->model_id;
            $metadata->field_name = $request->field_name ?? $metadata->field_name;
            $metadata->field_value = $request->field_value ?? $metadata->field_value;
            $metadata->scope = $request->scope ?? $metadata->scope;
            $metadata->applies_to = $request->applies_to ?? $metadata->applies_to;
            $metadata->override_behavior = $request->override_behavior ?? $metadata->override_behavior;
            $metadata->valid_use_case = $request->valid_use_case ?? $metadata->valid_use_case;

            $metadata->save();
            return MetadataResponseHandler::sendUpdatedResponse($metadata);
        } catch (\Exception $e) {
            Log::error('Metadata update error: ' . $e->getMessage());
            return MetadataResponseHandler::sendErrorResponse('An error occurred - ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            $metadata = Metadata::find($id);
            if (!$metadata) {
                return MetadataResponseHandler::sendErrorResponse('Metadata not found');
            }
            $metadata->delete();
            return MetadataResponseHandler::sendDeletedResponse($metadata);
        } catch (\Exception $e) {
            return MetadataResponseHandler::sendErrorResponse('An error occurred');
        }
    }
}