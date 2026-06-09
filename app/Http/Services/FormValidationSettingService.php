<?php

namespace App\Http\Services;

use App\Http\Enums\SystemMessages;
use App\Http\Requests\FormValidationSettingRequest;
use App\Http\Responses\FormValidationSettingResponseHandler;
use App\Models\FormValidationSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Helpers\Helper;
use Illuminate\Support\Str;

class FormValidationSettingService
{

    protected $table = 'form_validation_settings';

    /**
     * Get all validation settings for a model
     */
    public function getByModel(string $modelName)
    {
        return DB::table($this->table)
            ->where('model_name', $modelName)
            ->get();
    }

    /**
     * Get a single field setting
     */
    public function getField(string $modelName, string $fieldName)
    {
        return DB::table($this->table)
            ->where('model_name', $modelName)
            ->where('field_name', $fieldName)
            ->first();
    }

    public function create(FormValidationSettingRequest $request)
    {
        try {
            DB::beginTransaction();

            $formValidationSetting = new FormValidationSetting();
            $formValidationSetting->uuid = (string) Str::uuid();
            $formValidationSetting->model_name = $request->model_name ?? null;
            $formValidationSetting->field_name = $request->field_name ?? null;
            $formValidationSetting->attributes = $request->attributes ?? null;
            $formValidationSetting->save();

            // Example custom ID generation
            $formValidationSetting->code = Helper::generateFormattedID(strtoupper(substr('FormValidationSetting', 0, 4)), $formValidationSetting->id);
            $formValidationSetting->save();

            DB::commit();
            return FormValidationSettingResponseHandler::sendCreatedResponse($formValidationSetting);
        } catch (\Exception $e) {
            \Log::error('FormValidationSetting creation error: ' . $e->getMessage());
            return response()->json(['message' => 'An error occurred', 'error' => $e->getMessage()], 500);
        }
    }

    public function getByModelWithAttributes(string $modelName)
    {
                $model_name = 'App\\Models\\' . $modelName;
        try {
            $settings = FormValidationSetting::where('model_name', $model_name)
                ->get(['field_name', 'attributes']);

            if ($settings->isEmpty()) {
                return FormValidationSettingResponseHandler::sendErrorResponse(
                    'No validation settings found for this model'
                );
            }

            // Ensure attributes are always arrays
            $data = $settings->map(function ($item) {
                return [
                    'field_name' => $item->field_name,
                    'attributes' => is_array($item->attributes)
                        ? $item->attributes
                        : json_decode($item->attributes, true),
                ];
            });

            return FormValidationSettingResponseHandler::sendFetchedResponse($data);
        } catch (\Exception $e) {
            \Log::error('FormValidationSetting fetch error: ' . $e->getMessage());
            return FormValidationSettingResponseHandler::sendErrorResponse('An error occurred');
        }
    }


    public function updateByModelAndField(Request $request)
    {
        $model_name = 'App\\Models\\' . $request->model_name;
        try {
            $setting = FormValidationSetting::where('model_name', $model_name)
                ->where('field_name', $request->field_name)
                ->first();

            if (!$setting) {
                return FormValidationSettingResponseHandler::sendErrorResponse(
                    'Validation setting not found'
                );
            }

            // Existing attributes from DB
            $existingAttributes = is_array($setting->attributes)
                ? $setting->attributes
                : json_decode($setting->attributes, true);

            $incomingAttributes = $request->input('attributes', []);

            // 1️⃣ Validate keys (NO new keys allowed)
            foreach ($incomingAttributes as $key => $value) {
                if (!array_key_exists($key, $existingAttributes)) {
                    return FormValidationSettingResponseHandler::sendErrorResponse(
                        "Invalid attribute key: {$key}"
                    );
                }
            }

            // 2️⃣ Merge only provided keys
            $updatedAttributes = array_merge(
                $existingAttributes,
                $incomingAttributes
            );

            // 3️⃣ Save
            $setting->attributes = $updatedAttributes;
            $setting->save();

            return FormValidationSettingResponseHandler::sendUpdatedResponse($setting);
        } catch (\Exception $e) {
            \Log::error('FormValidationSetting update error: ' . $e->getMessage());
            return FormValidationSettingResponseHandler::sendErrorResponse('An error occurred');
        }
    }


    public function index(Request $request)
    {
        try {
            $perPage = $request->get('per_page', 10);
            $search = $request->get('search', '');

            $data = FormValidationSetting::when($search, function ($query, $search) {
                return $query->where('name', 'ILIKE', "%{$search}%")
                    ->orWhere('remarks', 'ILIKE', "%{$search}%")
                    ->orWhere('code', 'ILIKE', "%{$search}%");
            })->paginate($perPage);

            
            return FormValidationSettingResponseHandler::sendFetchedResponse($data);
        } catch (\Exception $e) {
            return FormValidationSettingResponseHandler::sendErrorResponse('An error occurred');
        }
    }

    
    public function index(Request $request)
    {
        try {
            $perPage = (int) $request->get('per_page', 10);
            $search  = $request->get('search');

            $query = FormValidationSetting::query();

            // ✅ Proper searchable columns
            if ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('model_name', 'ILIKE', "%{$search}%")
                        ->orWhere('field_name', 'ILIKE', "%{$search}%");
                });
            }

            $paginator = $query->orderBy('model_name')
                ->orderBy('field_name')
                ->paginate($perPage);

            // ✅ Transform data (decode attributes)
            $items = collect($paginator->items())->map(function ($item) {
                return [
                    'id'         => $item->id,
                    'model_name' => $item->model_name,
                    'field_name' => $item->field_name,
                    'attributes' => is_array($item->attributes)
                        ? $item->attributes
                        : json_decode($item->attributes, true),
                    'created_at' => $item->created_at,
                    'updated_at' => $item->updated_at,
                ];
            });

            return response()->json([
                'status'  => 'success',
                'message' => 'Form Validation Settings fetched successfully',
                'data'    => [
                    'items' => $items,
                    'pagination' => [
                        'current_page' => $paginator->currentPage(),
                        'per_page'     => $paginator->perPage(),
                        'total'        => $paginator->total(),
                        'last_page'    => $paginator->lastPage(),
                    ],
                ],
            ], 200);
        } catch (\Exception $e) {
            \Log::error('FormValidationSetting index error: ' . $e->getMessage());

            return response()->json([
                'status'  => 'error',
                'message' => 'An error occurred'
            ], 500);
        }
    }

    public function show($id)
    {
        try {
            $formValidationSetting = FormValidationSetting::find($id);
            if (!$formValidationSetting) {
                return FormValidationSettingResponseHandler::sendErrorResponse('FormValidationSetting not found');
            }
            return FormValidationSettingResponseHandler::sendFetchedResponse($formValidationSetting);
        } catch (\Exception $e) {
            return FormValidationSettingResponseHandler::sendErrorResponse('An error occurred');
        }
    }

    public function update(FormValidationSettingRequest $request, $id)
    {
        try {
            $formValidationSetting = FormValidationSetting::find($id);
            if (!$formValidationSetting) {
                return FormValidationSettingResponseHandler::sendErrorResponse('FormValidationSetting not found');
            }
            $formValidationSetting->model_name = $request->model_name ?? $formValidationSetting->model_name;
            $formValidationSetting->field_name = $request->field_name ?? $formValidationSetting->field_name;
            $formValidationSetting->attributes = $request->attributes ?? $formValidationSetting->attributes;
            $formValidationSetting->save();
            return FormValidationSettingResponseHandler::sendUpdatedResponse($formValidationSetting);
        } catch (\Exception $e) {
            return FormValidationSettingResponseHandler::sendErrorResponse('An error occurred');
        }
    }

    /**
     * Generate Laravel validation rules dynamically for a model
     */
    public function getValidationRules(string $modelName)
    {
        $settings = $this->getByModel($modelName);

        $rules = [];

        foreach ($settings as $field) {
            $attrs = json_decode($field->attributes, true);
            $fieldRules = [];

            $fieldRules[] = $attrs['required'] ? 'required' : 'nullable';
            if (!is_null($attrs['min'])) $fieldRules[] = 'min:' . $attrs['min'];
            if (!is_null($attrs['max'])) $fieldRules[] = 'max:' . $attrs['max'];
            if (!empty($attrs['regex'])) $fieldRules[] = 'regex:' . $attrs['regex'];
            if (!empty($attrs['unique_table']) && !empty($attrs['unique_column'])) {
                $fieldRules[] = 'unique:' . $attrs['unique_table'] . ',' . $attrs['unique_column'];
            }

            $rules[$field->field_name] = $fieldRules;
        }

        return $rules;
    }

    public function destroy($id)
    {
        try {
            $formValidationSetting = FormValidationSetting::find($id);
            if (!$formValidationSetting) {
                return FormValidationSettingResponseHandler::sendErrorResponse('FormValidationSetting not found');
            }
            $formValidationSetting->delete();
            return FormValidationSettingResponseHandler::sendDeletedResponse($formValidationSetting);
        } catch (\Exception $e) {
            return FormValidationSettingResponseHandler::sendErrorResponse('An error occurred');
        }
    }
}
