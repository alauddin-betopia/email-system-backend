<?php

namespace App\Http\Services;

use App\Http\Requests\PermissionRequest;

use App\Models\Permission;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use App\Http\Responses\PermissionResponseHandler;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;
use App\Models\RoleHasPermission;


class PermissionService
{

    public function index(Request $request)
    {
        try {
            $search = $request->input('search');

            $query = Permission::select(
                'permissions.id as id',
                'permissions.name as name',
                'permissions.page_url as page_url',
                'permissions.backend_url as backend_url',
                'permissions.module as module',
                'permissions.created_at as created_at',
            );

            if (!empty($search)) {
                $query->where(function ($q) use ($search) {
                    $q->where('permissions.name', 'ILIKE', "%$search%")
                        ->orWhere('permissions.module', 'ILIKE', "%$search%")
                        ->orWhere('permissions.page_url', 'ILIKE', "%$search%")
                        ->orWhere('permissions.backend_url', 'ILIKE', "%$search%");
                });
            }

            $permissions = $query->orderBy('permissions.id', 'desc')->get();

            return PermissionResponseHandler::sendFetchedResponse($permissions);
        } catch (\Exception $e) {
            return PermissionResponseHandler::sendErrorResponse('An error occurred');
        }
    }


    public function create(PermissionRequest $request)
    {
        try {
            DB::beginTransaction();

            // Check if permission already exists
            $existingPermission = Permission::where('name', $request->name)
                ->where('guard_name', 'api')
                ->first();

            if ($existingPermission) {
                throw new \Exception("Permission with name {$request->name} already exists for guard api");
            }

            $permission = new Permission();
            $permission->name = $request->name;
            $permission->guard_name = 'api';
            $permission->page_url = $request->page_url;
            $permission->backend_url = $request->backend_url;
            $permission->module = $request->module;

            $permission->save();

            $superAdminRole = Role::where('name', 'Super Admin')->first();

            DB::table('role_has_permissions')->insert([
                'permission_id' => $permission->id,
                'role_id' => $superAdminRole->id
            ]);




            DB::commit();

            return PermissionResponseHandler::sendCreatedResponse($permission);
        } catch (\Exception $e) {
            DB::rollBack();

            // Log the exception and return the error
            Log::error('Permission creation error: ' . $e->getMessage());
            return response()->json([
                'message' => 'An error occurred',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function createCrudPermissions($request)
    {
        try {
            DB::beginTransaction();

            // $allPermissions = Permission::all();

            // return $allPermissions;


            $module = $request->module;
            // Keep original module name for permission names and page URLs
            $backendPrefix = $module . 's';

            // Define CRUD permission templates
            $permissions = [
                [
                    "name" => "{$module}-view",
                    "page_url" => $module,
                    "backend_url" => "{$backendPrefix}/getData"
                ],
                [
                    "name" => "{$module}-get_by_id",
                    "page_url" => "get_{$module}/:id",
                    "backend_url" => "{$backendPrefix}/getData/{id}"
                ],
                [
                    "name" => "{$module}-create",
                    "page_url" => "add_{$module}",
                    "backend_url" => "{$backendPrefix}/store"
                ],
                [
                    "name" => "{$module}-edit",
                    "page_url" => "edit_{$module}/:id",
                    "backend_url" => "{$backendPrefix}/update/{id}"
                ],
                [
                    "name" => "{$module}-delete",
                    "page_url" => "delete_{$module}/:id",
                    "backend_url" => "{$backendPrefix}/destroy/{id}"
                ]
            ];

            $createdPermissions = [];
            $superAdminRole = Role::where('name', 'Super Admin')->first();


            foreach ($permissions as $permissionData) {
                // Check if permission already exists
                $existingPermission = Permission::where('name', $permissionData['name'])
                    ->where('guard_name', 'api')
                    ->first();

                if ($existingPermission) {
                    continue; // Skip if permission already exists
                }

                // Create new permission
                $permission = new Permission();
                $permission->name = $permissionData['name'];
                $permission->guard_name = 'api';
                $permission->page_url = $permissionData['page_url'];
                $permission->backend_url = $permissionData['backend_url'];
                $permission->module = $module;
                $permission->save();

                $createdPermissions[] = $permission;


                // // Assign permissions to 'Super Admin' role
                DB::table('role_has_permissions')->insert([
                    'permission_id' => $permission->id,
                    'role_id' => $superAdminRole->id
                ]);
            }

            DB::commit();
            // Assign permissions to 'Super Admin' role
            // $superAdminRole = Role::where('name', 'Super Admin')->first();
            // if ($superAdminRole) {
            //     $superAdminRole->givePermissionTo($createdPermissions);
            // }



            return response()->json([
                'status' => true,
                'message' => 'CRUD permissions created successfully',
                'data' => [
                    'module' => $module,
                    'permissions' => $createdPermissions
                ]
            ], 201);
        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('CRUD permissions creation error: ' . $e->getMessage());
            return response()->json([
                'message' => 'An error occurred',
                'error' => $e->getMessage()
            ], 500);
        }
    }


    public function show($id)
    {
        try {
            $permission = Permission::find($id);

            if (!$permission) {
                return PermissionResponseHandler::sendErrorResponse('Permission not found');
            }

            return PermissionResponseHandler::sendFetchedResponse($permission);
        } catch (\Exception $e) {
            return PermissionResponseHandler::sendErrorResponse('An error occurred');
        }
    }

    public function update(PermissionRequest $request, $id)
    {
        try {
            $permission = Permission::find($id);
            $oldData = Permission::find($id);

            if (!$permission) {
                return PermissionResponseHandler::sendErrorResponse('Permission not found');
            }

            $permission->name                          = $request->name;
            $permission->module                        = $request->module;
            $permission->page_url                      = $request->page_url;
            $permission->backend_url                   = $request->backend_url;


            $permission->save();

            return PermissionResponseHandler::sendUpdatedResponse($permission, $oldData);
        } catch (\Exception $e) {
            return PermissionResponseHandler::sendErrorResponse('An error occurred');
        }
    }

    public function destroy($id)
    {
        try {
            $permission = Permission::find($id);

            if (!$permission) {
                return PermissionResponseHandler::sendErrorResponse('Permission not found');
            }

            $isUsed = DB::table('role_has_permissions')->where('permission_id', $id)->exists();

            if ($isUsed) {
                return PermissionResponseHandler::sendErrorResponse('This permission is assigned to a role and cannot be deleted.');
            }

            $permission->delete();

            return PermissionResponseHandler::sendDeletedResponse($permission);
        } catch (\Exception $e) {
            return PermissionResponseHandler::sendErrorResponse('An error occurred');
        }
    }
}
