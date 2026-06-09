<?php

namespace App\Http\Controllers\api\v1;

use Illuminate\Http\Request;
use App\Models\Permission;
use Illuminate\Support\Facades\Hash;
use App\Http\Controllers\Controller;
use App\Http\Services\PermissionService;
use Illuminate\Http\Response;
use App\Http\Requests\PermissionRequest;




class PermissionController extends Controller
{

    protected $permissionService;

    public function __construct(PermissionService $permissionService)
    {
        $this->permissionService = $permissionService;
    }
    // Get all permissions
    public function index(Request $request)
    {
        $permissions = $this->permissionService->index($request);

        // return response()->json($permissions);
        return $permissions;
    }

    // Create a new permission
    public function store(PermissionRequest $request)
    {

        $responseData = $this->permissionService->create($request);

        // return response()->json($responseData, Response::HTTP_CREATED);
        return $responseData;
    }


    // Create a new permission
    public function create_crud_permissions(Request $request)
    {

        $responseData = $this->permissionService->createCrudPermissions($request);

        // return response()->json($responseData, Response::HTTP_CREATED);
        return $responseData;
    }



    // Get a single permission
    public function show($id)
    {
        $responseData = $this->permissionService->show($id);

        // return response()->json($responseData);
        return $responseData;
    }


    // Update a permission
    public function update(PermissionRequest $request, $id)
    {
        $responseData = $this->permissionService->update($request, $id);

        // return response()->json($responseData);
        return $responseData;
    }




    // Delete a permission
    public function destroy($id)
    {
        $responseData = $this->permissionService->destroy($id);

        // return response()->json($responseData);
        return $responseData;
    }
}
