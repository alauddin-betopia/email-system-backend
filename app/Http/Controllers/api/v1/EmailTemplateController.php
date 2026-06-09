<?php

namespace App\Http\Controllers\api\v1;

use App\Http\Controllers\Controller;
use App\Http\Requests\EmailTemplateRequest;
use App\Http\Services\EmailTemplateService;
use Illuminate\Http\Request;

class EmailTemplateController extends Controller
{
    protected $EmailTemplateService;

    public function __construct(EmailTemplateService $EmailTemplateService) {
            $this->EmailTemplateService = $EmailTemplateService;
    }

    public function index(Request $request) {
            return $this->EmailTemplateService->index($request);
    }
    public function store(EmailTemplateRequest $r) {
            return $this->EmailTemplateService->create($r);
    }

    public function show($id) {
            return $this->EmailTemplateService->show($id);
    }
    public function update(EmailTemplateRequest $r, $id) {
            return $this->EmailTemplateService->update($r, $id);
    }
    public function destroy($id) {
            $this->EmailTemplateService->destroy($id);

            return response()->json(['message' => 'EmailTemplate deleted']);
    }

    public function versions($id) {
        return $this->EmailTemplateService->getVersions($id);
    }

    public function showVersion($templateId, $versionId) {
        return $this->EmailTemplateService->showVersion($templateId, $versionId);
    }

    public function restoreVersion($templateId, $versionId) {
        return $this->EmailTemplateService->restoreVersion($templateId, $versionId);
    }

    public function deleteVersionHistory($id) {
        return $this->EmailTemplateService->deleteVersionHistory($id);
    }

    public function deleteVersion($templateId, $versionId) {
        return $this->EmailTemplateService->deleteVersion($templateId, $versionId);
    }
}
