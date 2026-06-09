<?php

namespace App\Http\Controllers\api\v1;

use Illuminate\Http\Request;
use App\Models\RoleHasPermission;
use Illuminate\Support\Facades\Hash;
use App\Http\Controllers\Controller;
use App\Http\Services\RoleHasPermissionService;
use Illuminate\Http\Response;
use App\Http\Requests\RoleHasPermissionRequest;
use Spatie\Permission\Models\Role;




class RoleHasPermissionController extends Controller
{

    protected $roleHasPermissionService;

    public function __construct(RoleHasPermissionService $roleHasPermissionService)
    {
        $this->roleHasPermissionService = $roleHasPermissionService;
    }
    // Get all roleHasPermissions
    public function index(Request $request)
    {
        $roleHasPermissions = $this->roleHasPermissionService->index($request);

        // return response()->json($roleHasPermissions);
        return $roleHasPermissions;
    }

    // Get a single roleHasPermission
    public function getDataByRoleId($role_id)
    {
        $responseData = $this->roleHasPermissionService->getDataByRoleId($role_id);

        // return response()->json($responseData);
        return $responseData;
    }



    // sync roleHasPermission
    public function syncRolePermissions(Request $request, $roleId)
    {
        // return $roleId;
        // return $request->permissions;
        $role = Role::with('permissions')->findOrFail($roleId);
        $responseData = $this->roleHasPermissionService->syncRolePermissions($request, $role);

        // return response()->json($responseData);
        return $responseData;
    }

    // sync roleHasPermission
    public function giveRolePermissions(Request $request, $roleId)
    {
        $role = Role::with('permissions')->findOrFail($roleId);
        // return $role;
        $responseData = $this->roleHasPermissionService->giveRolePermissions($request, $role);

        // return response()->json($responseData);
        return $responseData;
    }
}
