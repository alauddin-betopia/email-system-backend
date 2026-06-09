<?php

namespace App\Http\Services;

use App\Http\Enums\SystemMessages;
use App\Http\Requests\SettingSmtpRequest;
use App\Http\Responses\SettingSmtpResponseHandler;
use App\Models\SettingSmtp;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Helpers\Helper;
use Illuminate\Support\Str;

class SettingSmtpService
{
    public function create(SettingSmtpRequest $request)
    {
        try {
            DB::beginTransaction();

            $settingSmtp = new SettingSmtp();
            $settingSmtp->uuid = (string) Str::uuid();
            $settingSmtp->mail_mailer = $request->mail_mailer ?? null;
            $settingSmtp->mail_host = $request->mail_host ?? null;
            $settingSmtp->mail_port = $request->mail_port ?? null;
            $settingSmtp->mail_username = $request->mail_username ?? null;
            $settingSmtp->mail_password = $request->mail_password ?? null;
            $settingSmtp->mail_encryption = $request->mail_encryption ?? null;
            $settingSmtp->mail_from_address = $request->mail_from_address ?? null;
            $settingSmtp->mail_from_name = $request->mail_from_name ?? null;
            $settingSmtp->company_id = $request->company_id ?? null;
            $settingSmtp->save();

            // Example custom ID generation
            $settingSmtp->code = Helper::generateFormattedID(strtoupper(substr('SettingSmtp', 0, 4)), $settingSmtp->id);
            $settingSmtp->save();

            DB::commit();
            return SettingSmtpResponseHandler::sendCreatedResponse($settingSmtp);
        } catch (\Exception $e) {
            \Log::error('SettingSmtp creation error: ' . $e->getMessage());
            return response()->json(['message' => 'An error occurred', 'error' => $e->getMessage()], 500);
        }
    }

    public function index(Request $request)
    {
        try {
            $perPage = $request->get('per_page', 10);
            $search = $request->get('search', '');

            $data = SettingSmtp::with('company')->when($search, function ($query, $search) {
                return $query->where('name', 'ILIKE', "%{$search}%")
                    ->orWhere('remarks', 'ILIKE', "%{$search}%")
                    ->orWhere('code', 'ILIKE', "%{$search}%");
            })->paginate($perPage);

            return SettingSmtpResponseHandler::sendFetchedResponse($data);
        } catch (\Exception $e) {
            return SettingSmtpResponseHandler::sendErrorResponse('An error occurred' . $e);
        }
    }

    public function show($id)
    {
        try {
            $settingSmtp = SettingSmtp::find($id);
            if (!$settingSmtp) {
                return SettingSmtpResponseHandler::sendErrorResponse('SettingSmtp not found');
            }
            return SettingSmtpResponseHandler::sendFetchedResponse($settingSmtp);
        } catch (\Exception $e) {
            return SettingSmtpResponseHandler::sendErrorResponse('An error occurred');
        }
    }

    // public function update(SettingSmtpRequest $request, $id)
    // {
    //     try {
    //         $settingSmtp = SettingSmtp::find($id);


    //         if (!$settingSmtp) {
    //             return SettingSmtpResponseHandler::sendErrorResponse('SettingSmtp not found');
    //         }

    //         $settingSmtp->mail_mailer = $request->mail_mailer ?? null;
    //         $settingSmtp->mail_host = $request->mail_host ?? null;
    //         $settingSmtp->mail_port = $request->mail_port ?? null;
    //         $settingSmtp->mail_username = $request->mail_username ?? null;
    //         $settingSmtp->mail_password = $request->mail_password ?? null;
    //         $settingSmtp->mail_encryption = $request->mail_encryption ?? null;
    //         $settingSmtp->mail_from_address = $request->mail_from_address ?? null;
    //         $settingSmtp->mail_from_name = $request->mail_from_name ?? null;
    //         $settingSmtp->company_id = $request->company_id ?? null;

    //         $settingSmtp->save();
    //         return SettingSmtpResponseHandler::sendUpdatedResponse($settingSmtp);
    //     } catch (\Exception $e) {
    //         return SettingSmtpResponseHandler::sendErrorResponse('An error occurred');
    //     }
    // }

    public function update(SettingSmtpRequest $request, $id)
    {
        try {
            $settingSmtp = SettingSmtp::find($id);

            if (!$settingSmtp) {
                return SettingSmtpResponseHandler::sendErrorResponse('SettingSmtp not found');
            }

            // Only update fields if they exist in the request
            if ($request->has('mail_mailer')) {
                $settingSmtp->mail_mailer = $request->mail_mailer;
            }
            if ($request->has('mail_host')) {
                $settingSmtp->mail_host = $request->mail_host;
            }
            if ($request->has('mail_port')) {
                $settingSmtp->mail_port = $request->mail_port;
            }
            if ($request->has('mail_username')) {
                $settingSmtp->mail_username = $request->mail_username;
            }
            if ($request->has('mail_password')) {
                $settingSmtp->mail_password = $request->mail_password;
            }
            if ($request->has('mail_encryption')) {
                $settingSmtp->mail_encryption = $request->mail_encryption;
            }
            if ($request->has('mail_from_address')) {
                $settingSmtp->mail_from_address = $request->mail_from_address;
            }
            if ($request->has('mail_from_name')) {
                $settingSmtp->mail_from_name = $request->mail_from_name;
            }
            if ($request->has('company_id')) {
                $settingSmtp->company_id = $request->company_id;
            }

            $settingSmtp->save();

            return SettingSmtpResponseHandler::sendUpdatedResponse($settingSmtp);
        } catch (\Exception $e) {
            return SettingSmtpResponseHandler::sendErrorResponse('An error occurred');
        }
    }


    public function destroy($id)
    {
        try {
            $settingSmtp = SettingSmtp::find($id);
            if (!$settingSmtp) {
                return SettingSmtpResponseHandler::sendErrorResponse('SettingSmtp not found');
            }
            $settingSmtp->delete();
            return SettingSmtpResponseHandler::sendDeletedResponse($settingSmtp);
        } catch (\Exception $e) {
            return SettingSmtpResponseHandler::sendErrorResponse('An error occurred');
        }
    }
}
