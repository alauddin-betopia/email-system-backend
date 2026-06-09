<?php

namespace App\Http\Services;

use App\Http\Requests\RoleHasPermissionRequest;

use App\Models\RoleHasPermission;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use App\Http\Responses\RoleHasPermissionResponseHandler;
use App\Http\Responses\PermissionResponseHandler;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
// use Spatie\RoleHasPermission\Models\Role;
// use App\Models\Role;
// use App\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;


class RoleHasPermissionService
{

    public function index(Request $request)
    {
        try {
            $search = $request->input('search');

            $query = RoleHasPermission::select(
                'role_has_permissions.permission_id as permission_id',
                'role_has_permissions.role_id as role_id',
                'permissions.name as permission_name',
                'roles.name as role_name',
            )
                ->leftJoin('permissions', 'role_has_permissions.permission_id', '=', 'permissions.id')
                ->leftJoin('roles', 'role_has_permissions.role_id', '=', 'roles.id');

            if (!empty($search)) {
                $query->where(function ($q) use ($search) {
                    $q->where('permissions.name', 'ILIKE', "%$search%")
                        ->orWhere('roles.name', 'ILIKE', "%$search%");
                });
            }

            $roleHasPermissions = $query->get();

            return RoleHasPermissionResponseHandler::sendFetchedResponse($roleHasPermissions);
        } catch (\Exception $e) {
            // return $e;
            return RoleHasPermissionResponseHandler::sendErrorResponse('An error occurred');
        }
    }


    public function getAllPermissions()
    {
        try {

            $query = Permission::select(
                'permissions.id as id',
                'permissions.name as name',
                'permissions.module as module'

            );

            $permissions = $query->orderBy('permissions.id', 'asc')->get();

            return $permissions;
        } catch (\Exception $e) {
            return PermissionResponseHandler::sendErrorResponse('An error occurred');
        }
    }



    public function show($id)
    {
        try {
            $roleHasPermission = RoleHasPermission::find($id);

            if (!$roleHasPermission) {
                return RoleHasPermissionResponseHandler::sendErrorResponse('RoleHasPermission not found');
            }

            return RoleHasPermissionResponseHandler::sendFetchedResponse($roleHasPermission);
        } catch (\Exception $e) {
            return RoleHasPermissionResponseHandler::sendErrorResponse('An error occurred');
        }
    }


    // public function getDataByRoleId($role_id)
    // {
    //     try {

    //         $allPermissions = $this->getAllPermissions();
    //         $roleHasPermissions = RoleHasPermission::where('role_id', $role_id)->get();
    //         // return $allPermissions;
    //         // return $roleHasPermissions;
    //         // $query = RoleHasPermission::select(
    //         //     'role_has_permissions.permission_id as permission_id',
    //         //     'role_has_permissions.role_id as role_id',
    //         //     'permissions.name as permission_name',
    //         //     'roles.name as role_name',
    //         // )
    //         //     ->leftJoin('permissions', 'role_has_permissions.permission_id', '=', 'permissions.id')
    //         //     ->leftJoin('roles', 'role_has_permissions.role_id', '=', 'roles.id')
    //         //     ->where('role_has_permissions.role_id', $role_id);

    //         // $roleHasPermissions = $query->get();

    //         return RoleHasPermissionResponseHandler::sendFetchedResponse($roleHasPermissions);
    //     } catch (\Exception $e) {
    //         return RoleHasPermissionResponseHandler::sendErrorResponse('An error occurred');
    //     }
    // }
    // public function getDataByRoleId($role_id)
    // {
    //     try {

    //         $allPermissions = $this->getAllPermissions();
    //         $roleHasPermissions = RoleHasPermission::where('role_id', $role_id)->get();
    //         // return $roleHasPermissions;
    //         // return $allPermissions;


    //         return RoleHasPermissionResponseHandler::sendFetchedResponse($roleHasPermissions);
    //     } catch (\Exception $e) {
    //         return RoleHasPermissionResponseHandler::sendErrorResponse('An error occurred');
    //     }
    // }

    // public function getDataByRoleId($role_id)
    // {
    //     try {
    //         $allPermissions = $this->getAllPermissions(); // Fetch all permissions
    //         $roleHasPermissions = RoleHasPermission::where('role_id', $role_id)->pluck('permission_id')->toArray(); // Fetch assigned permissions

    //         // Prepare new dataset with "permission_status"
    //         $permissionsWithStatus = collect($allPermissions)->map(function ($permission) use ($roleHasPermissions) {
    //             return [
    //                 'id' => $permission['id'],
    //                 'name' => $permission['name'],
    //                 'module' => $permission['module'],
    //                 'permission_status' => in_array($permission['id'], $roleHasPermissions) // Check if permission is assigned
    //             ];
    //         });

    //         return RoleHasPermissionResponseHandler::sendFetchedResponse($permissionsWithStatus);
    //     } catch (\Exception $e) {
    //         return RoleHasPermissionResponseHandler::sendErrorResponse('An error occurred');
    //     }
    // }


    public function getDataByRoleId($roleId)
    {
        try {
            // Get role
            $role = Role::findOrFail($roleId);

            // Get permission IDs assigned to this role
            $rolePermissionIds = $role->permissions()->pluck('id')->toArray();

            // Get all permissions
            $allPermissions = Permission::all();

            // Attach permission_status
            $permissionsWithStatus = $allPermissions->map(function ($permission) use ($rolePermissionIds) {
                return [
                    'id' => $permission->id,
                    'name' => $permission->name,
                    'module' => $permission->module ?? null, // if you added module column
                    'permission_status' => in_array($permission->id, $rolePermissionIds),
                ];
            });

            return RoleHasPermissionResponseHandler::sendFetchedResponse($permissionsWithStatus);
        } catch (\Exception $e) {
            return RoleHasPermissionResponseHandler::sendErrorResponse(
                'Failed to fetch permissions'
            );
        }
    }


    public function syncRolePermissions(Request $request, Role $role)
    {
        try {
            // Method 1: Sync permissions (removes existing and adds new)
            // return $request->permissions;
            $role->syncPermissions($request->permissions);
            $role->load('permissions');

            // Method 2: Add additional permissions without removing existing
            // $role->givePermissionTo($request->permissions);

            // Method 3: Remove specific permissions
            // $role->revokePermissionTo($request->permissions);

            return response()->json([
                'success' => true,
                'message' => 'Role permissions updated successfully',
                'role' => [
                    'id' => $role->id,
                    'name' => $role->name,
                    'guard_name' => $role->guard_name,
                    'permissions' => $role->permissions->pluck('name')
                ]
            ]);
        } catch (\Exception $e) {
            return RoleHasPermissionResponseHandler::sendErrorResponse('An error occurred');
        }
    }

    public function giveRolePermissions(Request $request, Role $role)
    {
        try {
            // Method 1: Sync permissions (removes existing and adds new)
            // return $role;
            // $role->syncPermissions($request->permissions);
            // $role->load('permissions');

            // Method 2: Add additional permissions without removing existing
            $role->givePermissionTo($request->permissions);
            $role->load('permissions');

            // Method 3: Remove specific permissions
            // $role->revokePermissionTo($request->permissions);

            return response()->json([
                'success' => true,
                'message' => 'Role permissions updated successfully',
                'role' => [
                    'id' => $role->id,
                    'name' => $role->name,
                    'guard_name' => $role->guard_name,
                    'permissions' => $role->permissions->pluck('name')
                ]
            ]);
        } catch (\Exception $e) {
            return RoleHasPermissionResponseHandler::sendErrorResponse('An error occurred');
        }
    }
}
