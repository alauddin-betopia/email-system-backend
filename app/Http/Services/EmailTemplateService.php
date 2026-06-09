<?php

namespace App\Http\Services;

use App\Http\Enums\SystemMessages;
use App\Http\Requests\EmailTemplateRequest;
use App\Http\Responses\EmailTemplateResponseHandler;
use App\Models\EmailTemplate;
use App\Models\TemplateVersion;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Helpers\Helper;
use Illuminate\Support\Str;

class EmailTemplateService
{
    public function create(EmailTemplateRequest $request)
    {
        try {
            DB::beginTransaction();

            $emailTemplate = new EmailTemplate();
            $emailTemplate->uuid = (string) Str::uuid();
            $emailTemplate->name = $request->name ?? null;
            $emailTemplate->body = $request->body ?? null;
            $emailTemplate->created_by = $request->created_by ?? null;
            $emailTemplate->updated_by = $request->updated_by ?? null;
            $emailTemplate->company_id = $request->company_id ?? null;

            $emailTemplate->email_default_header_status = $request->email_default_header_status ?? false;
            $emailTemplate->email_default_footer_status = $request->email_default_footer_status ?? false;

            $emailTemplate->save();

            $emailTemplate->code = Helper::generateFormattedID(strtoupper(substr('EmailTemplate', 0, 4)), $emailTemplate->id);
            $emailTemplate->save();

            $this->createVersion($emailTemplate, 'Initial version');

            DB::commit();
            return EmailTemplateResponseHandler::sendCreatedResponse($emailTemplate);
        } catch (\Exception $e) {
            \Log::error('EmailTemplate creation error: ' . $e->getMessage());
            return response()->json(['message' => 'An error occurred', 'error' => $e->getMessage()], 500);
        }
    }

    public function index(Request $request)
    {
        try {
            $perPage = $request->get('per_page', 10);
            $search = $request->get('search');
            $data = EmailTemplate::when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search): void {
                    $q->where('name', 'ILIKE', "%{$search}%")
                        ->orWhere('code', 'ILIKE', "%{$search}%");
                });
            })->paginate($perPage);

            return EmailTemplateResponseHandler::sendFetchedResponse($data);
        } catch (\Exception $e) {
            return EmailTemplateResponseHandler::sendErrorResponse('An error occurred');
        }
    }

    public function show($id)
    {
        try {
            $emailTemplate = EmailTemplate::find($id);
            if (!$emailTemplate) {
                return EmailTemplateResponseHandler::sendErrorResponse('EmailTemplate not found');
            }
            return EmailTemplateResponseHandler::sendFetchedResponse($emailTemplate);
        } catch (\Exception $e) {
            return EmailTemplateResponseHandler::sendErrorResponse('An error occurred');
        }
    }

    public function update(EmailTemplateRequest $request, $id)
    {
        try {
            DB::beginTransaction();

            $emailTemplate = EmailTemplate::find($id);
            if (!$emailTemplate) {
                DB::rollBack();
                return EmailTemplateResponseHandler::sendErrorResponse('EmailTemplate not found');
            }

            $dirty = $emailTemplate->isDirty('name') || $emailTemplate->isDirty('body');
            $oldName = $emailTemplate->name;
            $oldBody = $emailTemplate->body;

            $emailTemplate->name = $request->name ?? $emailTemplate->name;
            $emailTemplate->body = $request->body ?? $emailTemplate->body;
            $emailTemplate->updated_by = $request->updated_by ?? $emailTemplate->updated_by;
            $emailTemplate->company_id = $request->company_id ?? $emailTemplate->company_id;

            $emailTemplate->email_default_header_status = $request->email_default_header_status ?? false;
            $emailTemplate->email_default_footer_status = $request->email_default_footer_status ?? false;

            if ($dirty || $emailTemplate->isDirty('name') || $emailTemplate->isDirty('body')) {
                $versionData = [
                    'name' => $oldName,
                    'body' => $oldBody,
                ];
                $this->createVersion($emailTemplate, 'Auto-saved before update', $versionData);
            }

            $emailTemplate->save();

            DB::commit();
            return EmailTemplateResponseHandler::sendUpdatedResponse($emailTemplate);
        } catch (\Exception $e) {
            DB::rollBack();
            return EmailTemplateResponseHandler::sendErrorResponse('An error occurred ' . $e);
        }
    }

    public function destroy($id)
    {
        try {
            $emailTemplate = EmailTemplate::find($id);
            if (!$emailTemplate) {
                return EmailTemplateResponseHandler::sendErrorResponse('EmailTemplate not found');
            }
            $emailTemplate->delete();
            return EmailTemplateResponseHandler::sendDeletedResponse($emailTemplate);
        } catch (\Exception $e) {
            return EmailTemplateResponseHandler::sendErrorResponse('An error occurred');
        }
    }

    public function getVersions($id)
    {
        try {
            $emailTemplate = EmailTemplate::find($id);
            if (!$emailTemplate) {
                return EmailTemplateResponseHandler::sendErrorResponse('EmailTemplate not found');
            }
            $versions = $emailTemplate->versions()->with('creator')->paginate(20);
            $currentVersionId = TemplateVersion::where('email_template_id', $id)
                ->orderBy('restored_at', 'desc')
                ->value('id');
            return response()->json([
                'data' => $versions,
                'current_version_id' => $currentVersionId,
                'message' => SystemMessages::EMAILTEMPLATE_FETCHED_SUCCESS->value,
                'status' => 'success',
                'code' => Response::HTTP_OK,
            ], Response::HTTP_OK);
        } catch (\Exception $e) {
            return EmailTemplateResponseHandler::sendErrorResponse('An error occurred');
        }
    }

    public function showVersion($templateId, $versionId)
    {
        try {
            $version = TemplateVersion::where('email_template_id', $templateId)->with('creator')->findOrFail($versionId);
            return EmailTemplateResponseHandler::sendFetchedResponse($version);
        } catch (\Exception $e) {
            return EmailTemplateResponseHandler::sendErrorResponse('Version not found');
        }
    }

    public function restoreVersion($templateId, $versionId)
    {
        try {
            DB::beginTransaction();

            $emailTemplate = EmailTemplate::findOrFail($templateId);
            $version = TemplateVersion::where('email_template_id', $templateId)->findOrFail($versionId);

            $emailTemplate->name = $version->name;
            $emailTemplate->body = $version->body;
            $emailTemplate->save();

            $version->restored_at = now();
            $version->save();
            $version->increment('restored_count');

            DB::commit();
            return EmailTemplateResponseHandler::sendUpdatedResponse($emailTemplate);
        } catch (\Exception $e) {
            DB::rollBack();
            return EmailTemplateResponseHandler::sendErrorResponse('An error occurred ' . $e);
        }
    }

    public function deleteVersionHistory($id)
    {
        try {
            DB::beginTransaction();

            $emailTemplate = EmailTemplate::find($id);
            if (!$emailTemplate) {
                return EmailTemplateResponseHandler::sendErrorResponse('EmailTemplate not found');
            }

            $currentVersionId = TemplateVersion::where('email_template_id', $id)
                ->orderBy('restored_at', 'desc')
                ->value('id');
            if (!$currentVersionId) {
                return EmailTemplateResponseHandler::sendErrorResponse('No versions to delete');
            }

            $deleted = TemplateVersion::where('email_template_id', $id)
                ->where('id', '!=', $currentVersionId)
                ->delete();

            DB::commit();

            return response()->json([
                'message' => "Deleted {$deleted} old version(s). Current version preserved.",
                'status' => 'success',
                'code' => 200,
            ], 200);
        } catch (\Exception $e) {
            DB::rollBack();
            return EmailTemplateResponseHandler::sendErrorResponse('An error occurred');
        }
    }

    public function deleteVersion($templateId, $versionId)
    {
        try {
            DB::beginTransaction();

            $emailTemplate = EmailTemplate::find($templateId);
            if (!$emailTemplate) {
                return EmailTemplateResponseHandler::sendErrorResponse('EmailTemplate not found');
            }

            $currentVersionId = TemplateVersion::where('email_template_id', $templateId)
                ->orderBy('restored_at', 'desc')
                ->value('id');
            if ((int) $versionId === (int) $currentVersionId) {
                return EmailTemplateResponseHandler::sendErrorResponse('Cannot delete the current version');
            }

            $version = TemplateVersion::where('email_template_id', $templateId)
                ->where('id', $versionId)
                ->first();

            if (!$version) {
                return EmailTemplateResponseHandler::sendErrorResponse('Version not found');
            }

            $version->delete();

            DB::commit();

            return response()->json([
                'message' => "Version #{$versionId} deleted.",
                'status' => 'success',
                'code' => 200,
            ], 200);
        } catch (\Exception $e) {
            DB::rollBack();
            return EmailTemplateResponseHandler::sendErrorResponse('An error occurred');
        }
    }

    private function createVersion(EmailTemplate $template, string $note = null, array $overrideData = null)
    {
        $data = $overrideData ?? [
            'name' => $template->name,
            'body' => $template->body,
        ];

        $version = new TemplateVersion();
        $version->email_template_id = $template->id;
        $version->name = $data['name'];
        $version->body = $data['body'];
        $version->company_id = $template->company_id;
        $version->created_by = auth()->id();
        $version->note = $note;
        $version->restored_at = now();
        $version->save();
        $version->increment('restored_count');

        return $version;
    }
}
