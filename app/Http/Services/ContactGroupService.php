<?php

namespace App\Http\Services;

use App\Http\Enums\SystemMessages;
use App\Http\Requests\ContactGroupRequest;
use App\Http\Responses\ContactGroupResponseHandler;
use App\Models\ContactGroup;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Helpers\Helper;
use Illuminate\Support\Str;

class ContactGroupService
{
    // public function create(ContactGroupRequest $request)
    // {
    //     try {
    //         DB::beginTransaction();

    //         $contactGroup = new ContactGroup();
    //         $contactGroup->uuid = (string) Str::uuid();
    //         $contactGroup->name = $request->name ?? null;
    //         $contactGroup->description = $request->description ?? null;
    //         $contactGroup->status = $request->status ?? null;
    //         $contactGroup->company_id = $request->company_id ?? null;
    //         $contactGroup->created_by = $request->created_by ?? null;
    //         $contactGroup->updated_by = $request->updated_by ?? null;
    //         $contactGroup->save();

    //         // Example custom ID generation
    //         $contactGroup->code = Helper::generateFormattedID(strtoupper(substr('ContactGroup', 0, 4)), $contactGroup->id);
    //         $contactGroup->save();

    //         DB::commit();
    //         return ContactGroupResponseHandler::sendCreatedResponse($contactGroup);
    //     } catch (\Exception $e) {
    //         \Log::error('ContactGroup creation error: ' . $e->getMessage());
    //         return response()->json(['message' => 'An error occurred', 'error' => $e->getMessage()], 500);
    //     }
    // }

    public function create(ContactGroupRequest $request)
    {
        try {
            DB::beginTransaction();

            $contactGroup = new ContactGroup();
            $contactGroup->uuid        = (string) Str::uuid();
            $contactGroup->name        = $request->name;
            $contactGroup->description = $request->description;
            $contactGroup->status      = $request->status ?? 'active';
            $contactGroup->company_id  = $request->company_id;
            $contactGroup->created_by  = auth()->id();
            $contactGroup->save();

            // Generate formatted code after ID exists
            $contactGroup->code = Helper::generateFormattedID(
                strtoupper(substr('ContactGroup', 0, 4)),
                $contactGroup->id
            );
            $contactGroup->save();

            // Attach Contacts (Pivot Insert)
            if ($request->filled('contacts')) {

                $contactIds = collect($request->contacts)
                    ->pluck('contact_id')
                    ->toArray();

                $contactGroup->contacts()->sync($contactIds);
            }

            DB::commit();

            return ContactGroupResponseHandler::sendCreatedResponse(
                $contactGroup->load('contacts')
            );
        } catch (\Exception $e) {

            DB::rollBack();
            \Log::error('ContactGroup Create Error: ' . $e->getMessage());

            return ContactGroupResponseHandler::sendErrorResponse('Failed to create Contact Group' . $e->getMessage());
        }
    }


    // public function index(Request $request)
    // {
    //     try {
    //         $perPage = $request->get('per_page', 10);
    //         $search = $request->get('search', '');

    //         $data = ContactGroup::when($search, function ($query, $search) {
    //             return $query->where('name', 'ILIKE', "%{$search}%")
    //                 ->orWhere('remarks', 'ILIKE', "%{$search}%")
    //                 ->orWhere('code', 'ILIKE', "%{$search}%");
    //         })->paginate($perPage);

    //         return ContactGroupResponseHandler::sendFetchedResponse($data);
    //     } catch (\Exception $e) {
    //         return ContactGroupResponseHandler::sendErrorResponse('An error occurred');
    //     }
    // }


    public function index(Request $request)
    {
        try {

            $perPage = $request->get('per_page', 10);
            $search  = $request->get('search');
            $status  = $request->get('status');
            $company = $request->get('company_id');

            $query = ContactGroup::query()
                ->with(['company', 'contacts'])
                ->withCount('contacts'); // 🔥 Adds contacts_count column

            // Search filter
            if ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'ILIKE', "%{$search}%")
                        ->orWhere('description', 'ILIKE', "%{$search}%")
                        ->orWhere('code', 'ILIKE', "%{$search}%");
                });
            }

            // Status filter
            if ($status) {
                $query->where('status', $status);
            }

            // Company filter
            if ($company) {
                $query->where('company_id', $company);
            }

            $data = $query->orderByDesc('id')->paginate($perPage);

            return ContactGroupResponseHandler::sendFetchedResponse($data);
        } catch (\Exception $e) {

            \Log::error('ContactGroup Index Error: ' . $e->getMessage());

            return ContactGroupResponseHandler::sendErrorResponse('Failed to fetch contact groups' . $e->getMessage());
        }
    }


    public function show($id)
    {
        try {

            $contactGroup = ContactGroup::with(['company', 'contacts'])
                ->withCount('contacts')->find($id);
            if (!$contactGroup) {
                return ContactGroupResponseHandler::sendErrorResponse('ContactGroup not found');
            }
            return ContactGroupResponseHandler::sendFetchedResponse($contactGroup);
        } catch (\Exception $e) {
            return ContactGroupResponseHandler::sendErrorResponse('An error occurred');
        }
    }

    // public function update(ContactGroupRequest $request, $id)
    // {
    //     try {
    //         $contactGroup = ContactGroup::find($id);
    //         if (!$contactGroup) {
    //             return ContactGroupResponseHandler::sendErrorResponse('ContactGroup not found');
    //         }
    //         $contactGroup->name = $request->name ?? $contactGroup->name;
    //         $contactGroup->description = $request->description ?? $contactGroup->description;
    //         $contactGroup->status = $request->status ?? $contactGroup->status;
    //         $contactGroup->company_id = $request->company_id ?? $contactGroup->company_id;
    //         $contactGroup->created_by = $request->created_by ?? $contactGroup->created_by;
    //         $contactGroup->updated_by = $request->updated_by ?? $contactGroup->updated_by;
    //         $contactGroup->save();
    //         return ContactGroupResponseHandler::sendUpdatedResponse($contactGroup);
    //     } catch (\Exception $e) {
    //         return ContactGroupResponseHandler::sendErrorResponse('An error occurred');
    //     }
    // }


    public function update(ContactGroupRequest $request, ContactGroup $contactGroup)
    {
        try {
            DB::beginTransaction();

            $contactGroup->name        = $request->name ?? $contactGroup->name;
            $contactGroup->description = $request->description ?? $contactGroup->description;
            $contactGroup->status      = $request->status ?? $contactGroup->status;
            $contactGroup->company_id  = $request->company_id ?? $contactGroup->company_id;
            $contactGroup->updated_by  = auth()->id();
            $contactGroup->save();

            // Sync Contacts
            if ($request->has('contacts')) {
                $contactIds = collect($request->contacts)
                    ->pluck('contact_id')
                    ->filter(fn($id) => \App\Models\Contact::where('id', $id)->exists())
                    ->toArray();

                $contactGroup->contacts()->sync($contactIds);
            }

            DB::commit();

            // Reload contacts properly
            $contactGroup->load('contacts');

            return ContactGroupResponseHandler::sendUpdatedResponse($contactGroup);
        } catch (\Exception $e) {

            DB::rollBack();
            \Log::error('ContactGroup Update Error: ' . $e->getMessage());

            return ContactGroupResponseHandler::sendErrorResponse('Failed to update Contact Group: ' . $e->getMessage());
        }
    }


    public function destroy($id)
    {
        try {
            $contactGroup = ContactGroup::find($id);
            if (!$contactGroup) {
                return ContactGroupResponseHandler::sendErrorResponse('ContactGroup not found');
            }
            $contactGroup->delete();
            return ContactGroupResponseHandler::sendDeletedResponse($contactGroup);
        } catch (\Exception $e) {
            return ContactGroupResponseHandler::sendErrorResponse('An error occurred');
        }
    }
}
