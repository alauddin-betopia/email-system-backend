<?php

namespace App\Http\Controllers\api\v1;

use App\Http\Controllers\Controller;
use  App\Http\Requests\FormValidationSettingRequest;
// use App\app\Http\Requests\UpdateFormValidationSettingRequest;
// use App\app\Http\Responses\FormValidationSettingResource;
use  App\Http\Services\FormValidationSettingService;
use  Illuminate\Http\Request;

class FormValidationSettingController extends Controller
{
        protected $FormValidationSettingService;

        public function __construct(FormValidationSettingService $FormValidationSettingService)
        {
                $this->FormValidationSettingService = $FormValidationSettingService;
        }

        public function index(Request $request)
        {
                return $this->FormValidationSettingService->index($request);
        }
        public function store(FormValidationSettingRequest $r)
        {
                return $this->FormValidationSettingService->create($r);
        }

        public function show($id)
        {
                return $this->FormValidationSettingService->show($id);
        }
        public function update(FormValidationSettingRequest $r, $id)
        {
                return $this->FormValidationSettingService->update($id, $r);
        }
        public function updateByModelAndField(Request $request)
        {
                return $this->FormValidationSettingService
                        ->updateByModelAndField($request);
        }

        public function getByModel(Request $request)
        {
                // $request->validate([
                //         'model_name' => 'required|string',
                // ]);

                return $this->FormValidationSettingService
                        ->getByModelWithAttributes($request->model_name);
        }

        public function destroy($id)
        {
                $this->FormValidationSettingService->delete($id);

                return response()->json(['message' => 'FormValidationSetting deleted']);
        }
}
