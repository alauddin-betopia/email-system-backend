<?php

namespace App\Http\Controllers\api\v1;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use App\Http\Controllers\Controller;
use App\Http\Services\UserService;
use Illuminate\Http\Response;
use App\Http\Requests\UserRequest;




class UserController extends Controller
{

    protected $userService;

    public function __construct(UserService $userService)
    {
        $this->userService = $userService;
    }
    // Get all users
    public function index(Request $request)
    {
        $users = $this->userService->index($request);

        // return response()->json($users);
        return $users;
    }

    // Create a new user
    public function store(UserRequest $request)
    {

        $responseData = $this->userService->create($request);

        // return response()->json($responseData, Response::HTTP_CREATED);
        return $responseData;
    }



    // Get a single user
    public function show($id)
    {
        $responseData = $this->userService->show($id);

        // return response()->json($responseData);
        return $responseData;
    }


    // Update a user
    public function update(UserRequest $request, $id)
    {
        $responseData = $this->userService->patchUpdate($request, $id);

        // return response()->json($responseData);
        return $responseData;
    }




    // Delete a user
    public function destroy($id)
    {
        $responseData = $this->userService->destroy($id);

        // return response()->json($responseData);
        return $responseData;
    }


    // validate_token
    public function validate_token()
    {
        $responseData = $this->userService->validate_token();

        return $responseData;
    }

    public function test(Request $request)
    {
        echo "test";
        return $request->all();
    }
}
