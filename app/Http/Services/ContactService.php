<?php

namespace App\Http\Services;

use App\Http\Enums\SystemMessages;
use App\Http\Requests\ContactRequest;
use App\Http\Responses\ContactResponseHandler;
use App\Models\Contact;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Helpers\Helper;
use Illuminate\Support\Str;

class ContactService
{
    public function create(ContactRequest $request)
    {
        try {
            DB::beginTransaction();

            $contact = new Contact();
            $contact->uuid = (string) Str::uuid();
            $contact->name = $request->name ?? null;
            $contact->photo = $request->photo ?? null;
            $contact->phone_number = $request->phone_number ?? null;
            $contact->email = $request->email ?? null;
            $contact->address = $request->address ?? null;
            $contact->date_of_birth = $request->date_of_birth ?? null;
            $contact->date_of_joining = $request->date_of_joining ?? null;
            $contact->employee_code = $request->employee_code ?? null;
            $contact->department_id = $request->department_id ?? null;
            $contact->designation_id = $request->designation_id ?? null;
            $contact->company_id = $request->company_id ?? null;
            $contact->branch_id = $request->branch_id ?? null;
            $contact->created_by = $request->created_by ?? null;
            $contact->updated_by = $request->updated_by ?? null;
            $contact->status = $request->status ?? null;
            $contact->save();

            // Example custom ID generation
            $contact->code = Helper::generateFormattedID(strtoupper(substr('Contact', 0, 4)), $contact->id);
            $contact->save();

            DB::commit();
            return ContactResponseHandler::sendCreatedResponse($contact);
        } catch (\Exception $e) {
            \Log::error('Contact creation error: ' . $e->getMessage());
            return response()->json(['message' => 'An error occurred', 'error' => $e->getMessage()], 500);
        }
    }

    // public function index(Request $request)
    // {
    //     try {
    //         $perPage = $request->get('per_page', 10);
    //         $search = $request->get('search', '');

    //         $data = Contact::when($search, function ($query, $search) {
    //             return $query->where('name', 'ILIKE', "%{$search}%")
    //                          ->orWhere('code', 'ILIKE', "%{$search}%")
    //                          ->orWhere('code', 'ILIKE', "%{$search}%");
    //         })->paginate($perPage);

    //         return ContactResponseHandler::sendFetchedResponse($data);
    //     } catch (\Exception $e) {
    //         return ContactResponseHandler::sendErrorResponse('An error occurred');
    //     }
    // }

    public function index(Request $request)
    {
        try {
            $perPage = $request->get('per_page', 10);
            $search = $request->get('search', '');
            $filters = $request->only([
                'department_id',
                'designation_id',
                'company_id',
                'branch_id',
                'status',
                'dob_from',      // date_of_birth from
                'dob_to',        // date_of_birth to
                'doj_from',      // date_of_joining from
                'doj_to',        // date_of_joining to
            ]);

            $data = Contact::with('department', 'designation', 'company', 'branch')
                // Search across multiple fields
                ->when($search, function ($query) use ($search) {
                    $query->where(function ($q) use ($search) {
                        $q->where('name', 'ILIKE', "%{$search}%")
                            ->orWhere('email', 'ILIKE', "%{$search}%")
                            ->orWhere('phone_number', 'ILIKE', "%{$search}%")
                            ->orWhere('code', 'ILIKE', "%{$search}%");
                    });
                })
                // Exact filters
                ->when(isset($filters['department_id']), fn($q) => $q->where('department_id', $filters['department_id']))
                ->when(isset($filters['designation_id']), fn($q) => $q->where('designation_id', $filters['designation_id']))
                ->when(isset($filters['company_id']), fn($q) => $q->where('company_id', $filters['company_id']))
                ->when(isset($filters['branch_id']), fn($q) => $q->where('branch_id', $filters['branch_id']))
                ->when(isset($filters['status']), fn($q) => $q->where('status', $filters['status']))
                // ->when(isset($filters['employee_code']), fn($q) => $q->where('employee_code', 'ILIKE', "%{$filters['employee_code']}%"))
                // Date of birth range filter
                ->when(isset($filters['dob_from']), fn($q) => $q->whereDate('date_of_birth', '>=', $filters['dob_from']))
                ->when(isset($filters['dob_to']), fn($q) => $q->whereDate('date_of_birth', '<=', $filters['dob_to']))
                // Date of joining range filter
                ->when(isset($filters['doj_from']), fn($q) => $q->whereDate('date_of_joining', '>=', $filters['doj_from']))
                ->when(isset($filters['doj_to']), fn($q) => $q->whereDate('date_of_joining', '<=', $filters['doj_to']))
                ->paginate($perPage);

            return ContactResponseHandler::sendFetchedResponse($data);
        } catch (\Exception $e) {
            \Log::error('Contact index error: ' . $e->getMessage());
            return ContactResponseHandler::sendErrorResponse('An error occurred ' . $e->getMessage());
        }
    }


    public function show($id)
    {
        try {
            $contact = Contact::find($id);
            if (!$contact) {
                return ContactResponseHandler::sendErrorResponse('Contact not found');
            }
            return ContactResponseHandler::sendFetchedResponse($contact);
        } catch (\Exception $e) {
            return ContactResponseHandler::sendErrorResponse('An error occurred');
        }
    }

    public function update(ContactRequest $request, $id)
    {
        try {
            $contact = Contact::find($id);
            if (!$contact) {
                return ContactResponseHandler::sendErrorResponse('Contact not found');
            }
            $contact->name = $request->name ?? $contact->name;
            $contact->photo = $request->photo ?? $contact->photo;
            $contact->phone_number = $request->phone_number ?? $contact->phone_number;
            $contact->email = $request->email ?? $contact->email;
            $contact->address = $request->address ?? $contact->address;
            $contact->date_of_birth = $request->date_of_birth ?? $contact->date_of_birth;
            $contact->date_of_joining = $request->date_of_joining ?? $contact->date_of_joining;
            $contact->employee_code = $request->employee_code ?? $contact->employee_code;
            $contact->department_id = $request->department_id ?? $contact->department_id;
            $contact->designation_id = $request->designation_id ?? $contact->designation_id;
            $contact->company_id = $request->company_id ?? $contact->company_id;
            $contact->branch_id = $request->branch_id ?? $contact->branch_id;
            $contact->created_by = $request->created_by ?? $contact->created_by;
            $contact->updated_by = $request->updated_by ?? $contact->updated_by;
            $contact->status = $request->status ?? $contact->status;
            $contact->save();
            return ContactResponseHandler::sendUpdatedResponse($contact);
        } catch (\Exception $e) {
            return ContactResponseHandler::sendErrorResponse('An error occurred');
        }
    }

    // public function bulkDelete(array $ids)
    // {
    //     try {
    //         if (empty($ids)) {
    //             return ContactResponseHandler::sendErrorResponse('No contacts selected');
    //         }

    //         $deletedCount = Contact::whereIn('id', $ids)->update([
    //             'deleted_at' => now(),
    //         ]);

    //         return response()->json([
    //             'message' => 'Contacts deleted successfully',
    //             'deleted_count' => $deletedCount
    //         ]);
    //     } catch (\Exception $e) {
    //         \Log::error('Bulk delete error: ' . $e->getMessage());
    //         return ContactResponseHandler::sendErrorResponse('Bulk delete failed');
    //     }
    // }

    public function bulkDelete(array $ids)
    {
        try {
            if (empty($ids)) {
                return ContactResponseHandler::sendErrorResponse('No contacts selected');
            }

            // Only target NOT already deleted records
            $query = Contact::whereIn('id', $ids)
                ->whereNull('deleted_at');

            $totalMatching = $query->count();

            // If none found (either invalid IDs)
            if ($totalMatching === 0) {
                return ContactResponseHandler::sendErrorResponse('Contacts not found');
            }

            // Perform bulk soft delete
            $deletedCount = $query->update([
                'deleted_at' => now(),
            ]);

            return response()->json([
                'message' => 'Contacts deleted successfully',
                'deleted_count' => $deletedCount,
            ]);
        } catch (\Exception $e) {
            \Log::error('Bulk delete error: ' . $e->getMessage());
            return ContactResponseHandler::sendErrorResponse('Bulk delete failed');
        }
    }

    public function destroy($id)
    {
        try {
            $contact = Contact::find($id);
            if (!$contact) {
                return ContactResponseHandler::sendErrorResponse('Contact not found');
            }
            $contact->delete();
            return ContactResponseHandler::sendDeletedResponse($contact);
        } catch (\Exception $e) {
            return ContactResponseHandler::sendErrorResponse('An error occurred');
        }
    }

    public function restoreAll()
    {
        try {
            DB::table('contacts')
                ->whereNotNull('deleted_at')
                ->update(['deleted_at' => null]);

            // return ContactResponseHandler::sendDeletedResponse('All contacts restored successfully');
        } catch (\Exception $e) {
            return ContactResponseHandler::sendErrorResponse('An error occurred');
        }
    }
}
