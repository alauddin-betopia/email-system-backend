<?php

namespace App\Http\Controllers\api\v1;

use Illuminate\Http\Request;
use App\Models\UserList;
use Illuminate\Support\Facades\Hash;
use App\Http\Controllers\Controller;
use App\Http\Services\UserListService;
use Illuminate\Http\Response;
use App\Http\Requests\UserListRequest;
use Illuminate\Support\Facades\DB;





class UserListController extends Controller
{

    protected $userListService;

    public function __construct(UserListService $userListService)
    {
        $this->userListService = $userListService;
    }
    // Get all userLists
    public function index(Request $request)
    {
        $userLists = $this->userListService->index($request);
        // $userLists = DB::connection('secondary_mysql')->table('userLists')->get();


        // return response()->json($userLists);
        return $userLists;
    }

    // Create a new userList
    public function store(UserListRequest $request)
    {

        $responseData = $this->userListService->create($request);

        // return response()->json($responseData, Response::HTTP_CREATED);
        return $responseData;
    }



    // Get a single userList
    public function show($id)
    {
        $responseData = $this->userListService->show($id);

        // return response()->json($responseData);
        return $responseData;
    }


    // Update a userList
    public function update(UserListRequest $request, $id)
    {
        $responseData = $this->userListService->update($request, $id);

        // return response()->json($responseData);
        return $responseData;
    }




    // Delete a userList
    public function destroy($id)
    {
        $responseData = $this->userListService->destroy($id);

        // return response()->json($responseData);
        return $responseData;
    }
}
