<?php

namespace App\Http\Services;

use App\Http\Requests\UserListRequest;

use App\Models\UserList;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use App\Http\Responses\UserListResponseHandler;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;

class UserListService
{

    public function index(Request $request)
    {
        // return "hello";
        try {
            $search = $request->input('search');

            $query = UserList::select(
                'users.id as id',
                'users.name as name',
                'users.email as email',
                'users.user_type as user_type',
                'users.user_access_mobile as user_access_mobile',
                'users.user_access_web as user_access_web',
                'users.phone as phone',
                'users.dob as dob',
                'users.gender as gender',
                'users.status as status',
                'users.device_id as device_fcm_token',
                'companies.name as company_name',

            )
                ->leftJoin('companies', 'users.company_id', '=', 'companies.id');

            if (!empty($search)) {
                $query->where(function ($q) use ($search) {
                    $q->where('users.name', 'ILIKE', "%$search%")
                        ->orWhere('users.email', 'ILIKE', "%$search%")
                        ->orWhere('users.user_type', 'ILIKE', "%$search%")
                        ->orWhere('users.user_access_mobile', 'ILIKE', "%$search%")
                        ->orWhere('users.user_access_web', 'ILIKE', "%$search%")
                        ->orWhere('users.phone', 'ILIKE', "%$search%")
                        ->orWhere('users.dob', 'ILIKE', "%$search%")
                        ->orWhere('users.gender', 'ILIKE', "%$search%")
                        ->orWhere('users.device_id', 'ILIKE', "%$search%")
                        ->orWhere('companies.name', 'ILIKE', "%$search%")
                        ->orWhere('users.status', 'ILIKE', "%$search%");
                });
            }

            $userLists = $query->orderBy('users.id', 'desc')->get();

            return UserListResponseHandler::sendFetchedResponse($userLists);
        } catch (\Exception $e) {
            return UserListResponseHandler::sendErrorResponse('An error occurred');
        }
    }



    public function create(UserListRequest $request)
    {
        return "not allowed";
        try {
            DB::beginTransaction();

            $userList = new UserList();
            $userList->name                      = $request->name;

            $userList->save();


            DB::commit();

            return UserListResponseHandler::sendCreatedResponse($userList);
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
            $userList = UserList::find($id);

            if (!$userList) {
                return UserListResponseHandler::sendErrorResponse('UserList not found');
            }

            return UserListResponseHandler::sendFetchedResponse($userList);
        } catch (\Exception $e) {
            return UserListResponseHandler::sendErrorResponse('An error occurred');
        }
    }

    public function update(UserListRequest $request, $id)
    {
        return "not allowed";

        try {
            $userList = UserList::find($id);
            $oldData = UserList::find($id);

            if (!$userList) {
                return UserListResponseHandler::sendErrorResponse('UserList not found');
            }

            $userList->name                      = $request->name;

            $userList->save();

            return UserListResponseHandler::sendUpdatedResponse($userList, $oldData);
        } catch (\Exception $e) {
            return UserListResponseHandler::sendErrorResponse('An error occurred');
        }
    }

    public function destroy($id)
    {
        return "not allowed";

        try {
            $userList = UserList::find($id);

            if (!$userList) {
                return UserListResponseHandler::sendErrorResponse('UserList not found');
            }

            $userList->delete();

            return UserListResponseHandler::sendDeletedResponse($userList);
        } catch (\Exception $e) {
            return UserListResponseHandler::sendErrorResponse('An error occurred');
        }
    }
}
