<?php

namespace App\Http\Services;

use App\Http\Enums\SystemMessages;
use App\Http\Requests\SettingRequest;
use App\Http\Responses\SettingResponseHandler;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Helpers\Helper;
use Illuminate\Support\Str;

class SettingService
{
    public function create(SettingRequest $request)
    {
        try {
            DB::beginTransaction();

            $setting = new Setting();
            $setting->uuid = (string) Str::uuid();
            $setting->app_name = $request->app_name ?? null;
            $setting->app_title = $request->app_title ?? null;
            $setting->app_email = $request->app_email ?? null;
            $setting->app_phone = $request->app_phone ?? null;
            $setting->app_address = $request->app_address ?? null;
            $setting->app_description = $request->app_description ?? null;
            $setting->app_logo = $request->app_logo ?? null;
            $setting->app_favicon = $request->app_favicon ?? null;

            $setting->mail_mailer = $request->mail_mailer ?? null;
            $setting->mail_host = $request->mail_host ?? null;
            $setting->mail_port = $request->mail_port ?? null;
            $setting->mail_username = $request->mail_username ?? null;
            $setting->mail_password = $request->mail_password ?? null;
            $setting->mail_encryption = $request->mail_encryption ?? null;
            $setting->mail_from_address = $request->mail_from_address ?? null;
            $setting->mail_from_name = $request->mail_from_name ?? null;
            $setting->company_id = $request->company_id ?? null;
            $setting->save();

            // Example custom ID generation
            $setting->code = Helper::generateFormattedID(strtoupper(substr('Setting', 0, 4)), $setting->id);
            $setting->save();

            DB::commit();
            return SettingResponseHandler::sendCreatedResponse($setting);
        } catch (\Exception $e) {
            \Log::error('Setting creation error: ' . $e->getMessage());
            return response()->json(['message' => 'An error occurred', 'error' => $e->getMessage()], 500);
        }
    }

    public function index(Request $request)
    {
        try {
            $perPage = $request->get('per_page', 10);
            $search = $request->get('search', '');

            $data = Setting::when($search, function ($query, $search) {
                return $query->where('name', 'ILIKE', "%{$search}%")
                    ->orWhere('remarks', 'ILIKE', "%{$search}%")
                    ->orWhere('code', 'ILIKE', "%{$search}%");
            })->paginate($perPage);

            return SettingResponseHandler::sendFetchedResponse($data);
        } catch (\Exception $e) {
            return SettingResponseHandler::sendErrorResponse('An error occurred');
        }
    }

    public function show($id)
    {
        try {
            $setting = Setting::find($id);
            if (!$setting) {
                return SettingResponseHandler::sendErrorResponse('Setting not found');
            }
            return SettingResponseHandler::sendFetchedResponse($setting);
        } catch (\Exception $e) {
            return SettingResponseHandler::sendErrorResponse('An error occurred');
        }
    }

    public function update(SettingRequest $request, $id)
    {
        try {
            $setting = Setting::find($id);
            if (!$setting) {
                return SettingResponseHandler::sendErrorResponse('Setting not found');
            }
            $setting->app_name = $request->app_name ?? $setting->app_name;
            $setting->app_title = $request->app_title ?? $setting->app_title;
            $setting->app_email = $request->app_email ?? $setting->app_email;
            $setting->app_phone = $request->app_phone ?? $setting->app_phone;
            $setting->app_address = $request->app_address ?? $setting->app_address;
            $setting->app_description = $request->app_description ?? $setting->app_description;
            $setting->app_logo = $request->app_logo ?? $setting->app_logo;
            $setting->app_favicon = $request->app_favicon ?? $setting->app_favicon;
            $setting->mail_mailer = $request->mail_mailer ?? $setting->mail_mailer;
            
            $setting->mail_host = $request->mail_host ?? $setting->mail_host;
            $setting->mail_port = $request->mail_port ?? $setting->mail_port;
            $setting->mail_username = $request->mail_username ?? $setting->mail_username;
            $setting->mail_password = $request->mail_password ?? $setting->mail_password;
            $setting->mail_encryption = $request->mail_encryption ?? $setting->mail_encryption;
            $setting->mail_from_address = $request->mail_from_address ?? $setting->mail_from_address;
            $setting->mail_from_name = $request->mail_from_name ?? $setting->mail_from_name;
            $setting->company_id = $request->company_id ?? $setting->company_id;
            $setting->save();
            return SettingResponseHandler::sendUpdatedResponse($setting);
        } catch (\Exception $e) {
            return SettingResponseHandler::sendErrorResponse('An error occurred');
        }
    }

    public function destroy($id)
    {
        try {
            $setting = Setting::find($id);
            if (!$setting) {
                return SettingResponseHandler::sendErrorResponse('Setting not found');
            }
            $setting->delete();
            return SettingResponseHandler::sendDeletedResponse($setting);
        } catch (\Exception $e) {
            return SettingResponseHandler::sendErrorResponse('An error occurred');
        }
    }
}
