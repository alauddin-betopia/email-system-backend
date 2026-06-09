<?php

namespace App\Http\Services;

use App\Http\Enums\SystemMessages;
use App\Http\Requests\SettingApplicationRequest;
use App\Http\Responses\SettingApplicationResponseHandler;
use App\Models\SettingApplication;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Helpers\Helper;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class SettingApplicationService
{
    // public function create(SettingApplicationRequest $request)
    // {
    //     try {
    //         DB::beginTransaction();

    //         $settingApplication = new SettingApplication();
    //         $settingApplication->uuid = (string) Str::uuid();

    //         $settingApplication->app_name = $request->app_name ?? null;
    //         $settingApplication->app_title = $request->app_title ?? null;
    //         $settingApplication->app_email = $request->app_email ?? null;
    //         $settingApplication->app_phone = $request->app_phone ?? null;
    //         $settingApplication->app_address = $request->app_address ?? null;
    //         $settingApplication->app_description = $request->app_description ?? null;
    //         $settingApplication->app_logo = $request->app_logo ?? null;
    //         $settingApplication->app_favicon = $request->app_favicon ?? null;
    //         $settingApplication->company_id = $request->company_id ?? null;

    //         $settingApplication->save();

    //         // Example custom ID generation
    //         $settingApplication->code = Helper::generateFormattedID(strtoupper(substr('SettingApplication',0,4)), $settingApplication->id);
    //         $settingApplication->save();

    //         DB::commit();
    //         return SettingApplicationResponseHandler::sendCreatedResponse($settingApplication);
    //     } catch (\Exception $e) {
    //         \Log::error('SettingApplication creation error: ' . $e->getMessage());
    //         return response()->json(['message' => 'An error occurred','error' => $e->getMessage()], 500);
    //     }
    // }

    public function create(SettingApplicationRequest $request)
    {
        try {
            DB::beginTransaction();

            $settingApplication = new SettingApplication();
            $settingApplication->uuid = (string) Str::uuid();

            $settingApplication->app_name = $request->app_name;
            $settingApplication->app_title = $request->app_title;
            $settingApplication->app_email = $request->app_email;
            $settingApplication->app_phone = $request->app_phone;
            $settingApplication->app_address = $request->app_address;
            $settingApplication->app_description = $request->app_description;
            $settingApplication->company_id = $request->company_id;

            // Save first to get ID
            $settingApplication->save();

            // Directory path
            $directory = "companies/{$settingApplication->company_id}/application";

            // Upload Logo
            if ($request->hasFile('app_logo')) {

                $file = $request->file('app_logo');

                $extension = $file->getClientOriginalExtension();
                $epoch = time();

                $fileName = "app_logo_{$epoch}.{$extension}";

                $logoPath = $file->storeAs(
                    $directory,
                    $fileName,
                    'public'
                );

                $settingApplication->app_logo = $logoPath;
            }



            // Upload Favicon
            if ($request->hasFile('app_favicon')) {

                $file = $request->file('app_favicon');

                $extension = $file->getClientOriginalExtension();
                $epoch = time();

                $fileName = "app_favicon_{$epoch}.{$extension}";

                $faviconPath = $file->storeAs(
                    $directory,
                    $fileName,
                    'public'
                );

                $settingApplication->app_favicon = $faviconPath;
            }

            // Generate Code
            $settingApplication->code = Helper::generateFormattedID(
                strtoupper(substr('SettingApplication', 0, 4)),
                $settingApplication->id
            );

            $settingApplication->save();

            DB::commit();

            return SettingApplicationResponseHandler::sendCreatedResponse($settingApplication);
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('SettingApplication creation error: ' . $e->getMessage());
            return response()->json(['message' => 'An error occurred ' . $e->getMessage()], 500);
        }
    }

    public function index(Request $request)
    {
        try {
            $perPage = $request->get('per_page', 10);
            $search = $request->get('search', '');

            $data = SettingApplication::when($search, function ($query, $search) {
                return $query->where('name', 'ILIKE', "%{$search}%")
                    ->orWhere('remarks', 'ILIKE', "%{$search}%")
                    ->orWhere('code', 'ILIKE', "%{$search}%");
            })->paginate($perPage);

            return SettingApplicationResponseHandler::sendFetchedResponse($data);
        } catch (\Exception $e) {
            return SettingApplicationResponseHandler::sendErrorResponse('An error occurred');
        }
    }

    public function show($id)
    {
        try {
            $settingApplication = SettingApplication::find($id);
            if (!$settingApplication) {
                return SettingApplicationResponseHandler::sendErrorResponse('SettingApplication not found');
            }
            return SettingApplicationResponseHandler::sendFetchedResponse($settingApplication);
        } catch (\Exception $e) {
            return SettingApplicationResponseHandler::sendErrorResponse('An error occurred');
        }
    }

    // public function update(SettingApplicationRequest $request, $id)
    // {
    //     try {
    //         $settingApplication = SettingApplication::find($id);

    //         if (!$settingApplication) {
    //             return SettingApplicationResponseHandler::sendErrorResponse('SettingApplication not found');
    //         }

    //         $settingApplication->app_name = $request->app_name ?? null;
    //         $settingApplication->app_title = $request->app_title ?? null;
    //         $settingApplication->app_email = $request->app_email ?? null;
    //         $settingApplication->app_phone = $request->app_phone ?? null;
    //         $settingApplication->app_address = $request->app_address ?? null;
    //         $settingApplication->app_description = $request->app_description ?? null;
    //         $settingApplication->app_logo = $request->app_logo ?? null;
    //         $settingApplication->app_favicon = $request->app_favicon ?? null;
    //         $settingApplication->company_id = $request->company_id ?? null;
    //         $settingApplication->save();

    //         return SettingApplicationResponseHandler::sendUpdatedResponse($settingApplication);
    //     } catch (\Exception $e) {
    //         return SettingApplicationResponseHandler::sendErrorResponse('An error occurred ' . $e);
    //     }
    // }

    public function update(SettingApplicationRequest $request, $id)
    {
        try {
            $settingApplication = SettingApplication::find($id);

            if (!$settingApplication) {
                return SettingApplicationResponseHandler::sendErrorResponse('SettingApplication not found');
            }

            $settingApplication->app_name = $request->app_name;
            $settingApplication->app_title = $request->app_title;
            $settingApplication->app_email = $request->app_email;
            $settingApplication->app_phone = $request->app_phone;
            $settingApplication->app_address = $request->app_address;
            $settingApplication->app_description = $request->app_description;

            $directory = "companies/{$settingApplication->company_id}/application";

            /*
        |--------------------------------------------------------------------------
        | Replace Logo (Proper Name + Safe Delete)
        |--------------------------------------------------------------------------
        */
            if ($request->hasFile('app_logo')) {

                // Delete old logo if exists
                if (
                    $settingApplication->app_logo &&
                    Storage::disk('public')->exists($settingApplication->app_logo)
                ) {

                    Storage::disk('public')->delete($settingApplication->app_logo);
                }

                $file = $request->file('app_logo');
                $extension = $file->getClientOriginalExtension();
                $epoch = now()->timestamp;
                $random = Str::random(5);

                $fileName = "app_logo_{$settingApplication->company_id}_{$epoch}.{$extension}";

                $logoPath = $file->storeAs($directory, $fileName, 'public');

                $settingApplication->app_logo = $logoPath;
            }

            /*
        |--------------------------------------------------------------------------
        | Replace Favicon (Proper Name + Safe Delete)
        |--------------------------------------------------------------------------
        */
            if ($request->hasFile('app_favicon')) {

                // Delete old favicon if exists
                if (
                    $settingApplication->app_favicon &&
                    Storage::disk('public')->exists($settingApplication->app_favicon)
                ) {

                    Storage::disk('public')->delete($settingApplication->app_favicon);
                }

                $file = $request->file('app_favicon');
                $extension = $file->getClientOriginalExtension();
                $epoch = now()->timestamp;
                $random = Str::random(5);

                $fileName = "app_favicon_{$settingApplication->company_id}_{$epoch}.{$extension}";

                $faviconPath = $file->storeAs($directory, $fileName, 'public');

                $settingApplication->app_favicon = $faviconPath;
            }


            $settingApplication->save();

            return SettingApplicationResponseHandler::sendUpdatedResponse($settingApplication);
        } catch (\Exception $e) {
            return SettingApplicationResponseHandler::sendErrorResponse('An error occurred');
        }
    }

    public function destroy($id)
    {
        try {
            $settingApplication = SettingApplication::find($id);
            if (!$settingApplication) {
                return SettingApplicationResponseHandler::sendErrorResponse('SettingApplication not found');
            }
            $settingApplication->delete();
            return SettingApplicationResponseHandler::sendDeletedResponse($settingApplication);
        } catch (\Exception $e) {
            return SettingApplicationResponseHandler::sendErrorResponse('An error occurred');
        }
    }
}
