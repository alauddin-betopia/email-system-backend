<?php

namespace App\Http\Services;

use App\Http\Enums\SystemMessages;
use App\Http\Requests\CompanyRequest;
use App\Http\Responses\CompanyResponseHandler;
use App\Models\Company;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Helpers\Helper;
use Illuminate\Support\Str;

class CompanyService
{
    public function create(CompanyRequest $request)
    {
        try {
            DB::beginTransaction();

            $company = new Company();
            $company->uuid = (string) Str::uuid();
            $company->company_name = $request->company_name ?? null;
            $company->company_address = $request->company_address ?? null;
            $company->company_logo = $request->company_logo ?? null;
            $company->company_website = $request->company_website ?? null;
            $company->company_email = $request->company_email ?? null;
            $company->company_phone = $request->company_phone ?? null;
            $company->description = $request->description ?? null;
            $company->save();

            // Example custom ID generation
            $company->code = Helper::generateFormattedID(strtoupper(substr('Company', 0, 4)), $company->id);
            $company->save();

            DB::commit();
            return CompanyResponseHandler::sendCreatedResponse($company);
        } catch (\Exception $e) {
            \Log::error('Company creation error: ' . $e->getMessage());
            return response()->json(['message' => 'An error occurred', 'error' => $e->getMessage()], 500);
        }
    }

    public function index(Request $request)
    {
        try {
            $perPage = $request->get('per_page', 10);
            $search = $request->get('search', '');

            $data = Company::when($search, function ($query, $search) {
                return $query->where('company_name', 'ILIKE', "%{$search}%")
                    ->orWhere('company_address', 'ILIKE', "%{$search}%")
                    ->orWhere('company_website', 'ILIKE', "%{$search}%")
                    ->orWhere('company_logo', 'ILIKE', "%{$search}%")
                    ->orWhere('company_email', 'ILIKE', "%{$search}%")
                    ->orWhere('company_phone', 'ILIKE', "%{$search}%")
                    ->orWhere('description', 'ILIKE', "%{$search}%");
                //  ->orWhere('code', 'ILIKE', "%{$search}%");
            })->paginate($perPage);

            return CompanyResponseHandler::sendFetchedResponse($data);
        } catch (\Exception $e) {
            return CompanyResponseHandler::sendErrorResponse('An error occurred');
        }
    }

    public function show($id)
    {
        try {
            $company = Company::find($id);
            if (!$company) {
                return CompanyResponseHandler::sendErrorResponse('Company not found');
            }
            return CompanyResponseHandler::sendFetchedResponse($company);
        } catch (\Exception $e) {
            return CompanyResponseHandler::sendErrorResponse('An error occurred');
        }
    }

    public function update(CompanyRequest $request, $id)
    {
        try {
            $company = Company::find($id);
            if (!$company) {
                return CompanyResponseHandler::sendErrorResponse('Company not found');
            }
            $company->company_name = $request->company_name ?? $company->company_name;
            $company->company_address = $request->company_address ?? $company->company_address;
            $company->company_logo = $request->company_logo ?? $company->company_logo;
            $company->company_website = $request->company_website ?? $company->company_website;
            $company->company_email = $request->company_email ?? $company->company_email;
            $company->company_phone = $request->company_phone ?? $company->company_phone;
            $company->description = $request->description ?? $company->description;
            $company->save();
            return CompanyResponseHandler::sendUpdatedResponse($company);
        } catch (\Exception $e) {
            return CompanyResponseHandler::sendErrorResponse('An error occurred');
        }
    }

    // public function destroy($id)
    // {
    //     try {
    //         $company = Company::find($id);
    //         if (!$company) {
    //             return CompanyResponseHandler::sendErrorResponse('Company not found');
    //         }
    //         $company->delete();
    //         return CompanyResponseHandler::sendDeletedResponse($company);
    //     } catch (\Exception $e) {
    //         return CompanyResponseHandler::sendErrorResponse('An error occurred');
    //     }
    // }

    public function destroy($id)
    {
        try {
            $company = Company::find($id);

            if (!$company) {
                return CompanyResponseHandler::sendErrorResponse('Company not found');
            }

            // if ($company->users()->exists() || 
            //     $company->projects()->exists()) {

            //     return CompanyResponseHandler::sendErrorResponse(
            //         'Company cannot be deleted because it is linked to other records.'
            //     );
            // }

            $company->delete();

            return CompanyResponseHandler::sendDeletedResponse($company);
        } catch (\Exception $e) {
            return CompanyResponseHandler::sendErrorResponse($e->getMessage());
        }
    }
}
