<?php

namespace App\Http\Services;

use App\Http\Requests\RoleRequest;

use App\Models\Role;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use App\Http\Responses\RoleResponseHandler;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;

class RoleService
{


    public function index(Request $request)
    {
        try {
            $perPage = $request->get('per_page', 10);
            $search = $request->get('search', '');
            $user = auth()->user();

            // Determine if user is a global admin
            $roleNames = $user ? $user->getRoleNames()->toArray() : [];
            // $isGlobalAdmin = in_array('Super Admin', $roleNames) || in_array('Election Commission', $roleNames);

            $roles = Role::when($search, function ($query, $search) {
                    return $query->where('name', 'ILIKE', "%{$search}%");
                    // ->orWhere('guard_name', 'ILIKE', "%{$search}%"); // if you want to search guard_name too
                })
                // If not global admin, you could optionally scope roles (e.g., exclude some roles)
                // ->when(!$isGlobalAdmin && $user, fn($q) => $q->where('id', '>', 0)) // Replace with your actual logic
                ->orderBy('id', 'desc')
                ->paginate($perPage);

            return RoleResponseHandler::sendFetchedResponse($roles);

        } catch (\Exception $e) {
            return RoleResponseHandler::sendErrorResponse('An error occurred - ' . $e->getMessage());
        }
    }

    // public function index(Request $request)
    // {
    //     try {
    //         $search = $request->input('search');

    //         $query = Role::select(
    //             'roles.id as id',
    //             'roles.name as name',
    //             // 'roles.guard_name as guard_name',
    //             // 'roles.created_at as created_at',
    //         );

    //         if (!empty($search)) {
    //             $query->where(function ($q) use ($search) {
    //                 $q->where('roles.name', 'ILIKE', "%$search%");
    //                 // ->orWhere('roles.guard_name', 'ILIKE', "%$search%");
    //             });
    //         }

    //         $roles = $query->orderBy('roles.id', 'desc')->get();

    //         return RoleResponseHandler::sendFetchedResponse($roles);
    //     } catch (\Exception $e) {
    //         return RoleResponseHandler::sendErrorResponse('An error occurred');
    //     }
    // }


    public function create(RoleRequest $request)
    {
        try {
            DB::beginTransaction();

            $role = new Role();
            $role->name                      = $request->name;
            $role->guard_name                = 'api';

            $role->save();


            DB::commit();

            return RoleResponseHandler::sendCreatedResponse($role);
        } catch (\Exception $e) {

            // Log the exception and return the error
            Log::error('Product creation error: ' . $e->getMessage());
            return response()->json([
                'message' => 'An error occurred',
                'error' => $e->getMessage()
            ], 500);
        }
    }
    public function show($id)
    {
        try {
            $role = Role::find($id);

            if (!$role) {
                return RoleResponseHandler::sendErrorResponse('Role not found');
            }

            return RoleResponseHandler::sendFetchedResponse($role);
        } catch (\Exception $e) {
            return RoleResponseHandler::sendErrorResponse('An error occurred');
        }
    }

    public function update(RoleRequest $request, $id)
    {
        try {
            $role = Role::find($id);
            $oldData = Role::find($id);

            if (!$role) {
                return RoleResponseHandler::sendErrorResponse('Role not found');
            }

            $role->name                      = $request->name;


            $role->save();

            return RoleResponseHandler::sendUpdatedResponse($role, $oldData);
        } catch (\Exception $e) {
            return RoleResponseHandler::sendErrorResponse('An error occurred');
        }
    }

    public function destroy($id)
    {
        try {
            $role = Role::find($id);

            if (!$role) {
                return RoleResponseHandler::sendErrorResponse('Role not found');
            }

            $role->delete();

            return RoleResponseHandler::sendDeletedResponse($role);
        } catch (\Exception $e) {
            return RoleResponseHandler::sendErrorResponse('An error occurred');
        }
    }
}
