<?php

namespace App\Http\Controllers\api\v1;

use Illuminate\Http\Request;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;
use App\Http\Controllers\Controller;
use App\Http\Services\RoleService;
use Illuminate\Http\Response;
use App\Http\Requests\RoleRequest;




class RoleController extends Controller
{

    protected $roleService;

    public function __construct(RoleService $roleService)
    {
        $this->roleService = $roleService;
    }
    // Get all roles
    public function index(Request $request)
    {
        $roles = $this->roleService->index($request);

        // return response()->json($roles);
        return $roles;
    }

    // Create a new role
    public function store(RoleRequest $request)
    {

        $responseData = $this->roleService->create($request);

        // return response()->json($responseData, Response::HTTP_CREATED);
        return $responseData;
    }



    // Get a single role
    public function show($id)
    {
        $responseData = $this->roleService->show($id);

        // return response()->json($responseData);
        return $responseData;
    }


    // Update a role
    public function update(RoleRequest $request, $id)
    {
        $responseData = $this->roleService->update($request, $id);

        // return response()->json($responseData);
        return $responseData;
    }




    // Delete a role
    public function destroy($id)
    {
        $responseData = $this->roleService->destroy($id);

        // return response()->json($responseData);
        return $responseData;
    }
}
