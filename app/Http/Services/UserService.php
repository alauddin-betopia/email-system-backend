<?php

namespace App\Http\Services;

use App\Models\Role;

use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Http\Requests\UserRequest;
use Illuminate\Support\Facades\DB;
use Tymon\JWTAuth\Facades\JWTAuth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Tymon\JWTAuth\Exceptions\JWTException;
use App\Http\Responses\UserResponseHandler;
use Tymon\JWTAuth\Exceptions\TokenExpiredException;


class UserService
{

    public function index(Request $request)
    {
        try {
            $search = $request->input('search');

            $query = User::with('roles') // Keep roles eager loaded
                ->leftJoin('companies', 'users.company_id', '=', 'companies.id')
                ->select([
                    'users.id',
                    'users.name',
                    'users.email',
                    'users.phone',
                    'users.gender',
                    'users.ttl',
                    'users.created_at',
                    'users.mfa_status',
                    'users.company_id',
                    'companies.company_name', // 👈 This puts it on the root level
                ]);

            if (!empty($search)) {
                $query->where(function ($q) use ($search) {
                    $q->where('users.name', 'ILIKE', "%$search%")
                        ->orWhere('users.email', 'ILIKE', "%$search%")
                        ->orWhere('users.phone', 'ILIKE', "%$search%");
                });
            }

            $users = $query->orderBy('users.id', 'desc')->get();

            // $users->each(function ($user) {
            //     $user->metadata = $user->resolvedMetadata();
            // });

            return UserResponseHandler::sendFetchedResponse($users);
        } catch (\Exception $e) {
            return UserResponseHandler::sendErrorResponse('An error occurred - ' . $e->getMessage());
        }
    }



    // public function index()
    // {
    //     try {
    //         // $users = User::get();
    //         $query = User::select(
    //             'users.id as id',
    //             'users.name as name',
    //             'users.email as email',
    //             'users.phone as phone',
    //             'users.gender as gender',
    //             'users.created_at as created_at',
    //         )
    //             ->orderBy('users.id', 'desc');

    //         $users = $query->get();

    //         return UserResponseHandler::sendFetchedResponse($users);
    //     } catch (\Exception $e) {
    //         return UserResponseHandler::sendErrorResponse('An error occurred');
    //     }
    // }

    public function create(UserRequest $request)
    {
        try {
            DB::beginTransaction();

            $user = new User();
            $user->uuid = (string) Str::uuid();
            $user->name                      = $request->name;
            $user->email                     = $request->email;
            $user->phone                     = $request->phone;
            $user->password                  = Hash::make($request->password);
            $user->gender                    = $request->gender;
            $user->company_id                  = $request->company_id;
            // $user->photo        = $request->photo;
            $user->status                    = 1;
            $user->mfa_status                = $request->mfa_status ?? false;

            if ($request->has('ttl')) {
                $user->ttl = abs($request->ttl);
            }

            $user->save();

            if ($request->has('role_id')) {
                $role = Role::find($request->role_id);
                if ($role) {
                    $user->assignRole($role);
                }
            }


            if ($request->has('metadata') && is_array($request->metadata)) {
                $user->setMetadata($request->metadata);
            }

            DB::commit();

            return UserResponseHandler::sendCreatedResponse($user);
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
            // $user = User::find($id);
            $user = User::with('roles') // Eager-load roles
                ->find($id);

            // $user->metadata = $user->resolvedMetadata();

            if (!$user) {
                return UserResponseHandler::sendErrorResponse('User not found');
            }

            return UserResponseHandler::sendFetchedResponse($user);
        } catch (\Exception $e) {
            return UserResponseHandler::sendErrorResponse('An error occurred while fetching user: ' . $e->getMessage());
        }
    }

    // public function update(UserRequest $request, $id)
    // {
    //     try {
    //         $user = User::find($id);
    //         $oldData = User::find($id);

    //         if (!$user) {
    //             return UserResponseHandler::sendErrorResponse('User not found');
    //         }

    //         $user->name                      = $request->name;
    //         $user->email                     = $request->email;
    //         $user->phone                     = $request->phone;
    //         // $user->password                  = $request->password;
    //         $user->gender                    = $request->gender;
    //         // $user->profile_image_link        = $request->profile_image_link;
    //         $user->profile_image_link        = null;

    //         if ($request->password) {
    //             $user->password = Hash::make($request->password);
    //         }



    //         $user->save();
    //         return UserResponseHandler::sendUpdatedResponse($user, $oldData);
    //     } catch (\Exception $e) {
    //         return UserResponseHandler::sendErrorResponse('An error occurred');
    //     }
    // }

    // public function update(UserRequest $request, $id)
    // {
    //     try {
    //         DB::beginTransaction();

    //         $user = User::find($id);
    //         $oldData = $user->replicate(); // Cloning the old data for logging or comparison

    //         if (!$user) {
    //             return UserResponseHandler::sendErrorResponse('User not found');
    //         }

    //         // Update user details
    //         $user->name               = $request->name;
    //         $user->email              = $request->email;
    //         $user->phone              = $request->phone;
    //         $user->password                  = Hash::make($request->password);
    //         $user->gender                    = $request->gender;
    //         $user->company_id                  = $request->company_id;
    //         $user->mfa_status                = $request->mfa_status ?? false;

    //         // $user->profile_image_link = null; // Profile image remains null unless provided

    //         if ($request->has('ttl')) {
    //             $user->ttl = abs($request->ttl);
    //         }

    //         // Check if password is being updated
    //         if ($request->filled('password')) {
    //             $user->password = Hash::make($request->password);
    //         }

    //         $user->save();

    //         // Update roles if role_id is provided
    //         if ($request->has('role_id')) {
    //             $role = Role::find($request->role_id);
    //             if ($role) {
    //                 $user->roles()->sync([$request->role_id]); // Sync ensures old roles are removed
    //             }
    //         }


    //         if ($request->has('metadata') && is_array($request->metadata)) {
    //             $user->setMetadata($request->metadata);
    //         }

    //         DB::commit();

    //         return UserResponseHandler::sendUpdatedResponse($user, $oldData);
    //     } catch (\Exception $e) {
    //         DB::rollBack();

    //         // Log the exception and return the error
    //         Log::error('User update error: ' . $e->getMessage());
    //         return response()->json([
    //             'message' => 'An error occurred',
    //             'error' => $e->getMessage()
    //         ], 500);
    //     }
    // }


    public function patchUpdate(UserRequest $request, $id)
    {
        try {
            DB::beginTransaction();

            $user = User::find($id);

            if (!$user) {
                return UserResponseHandler::sendErrorResponse('User not found');
            }

            $oldData = $user->replicate(); // Cloning the old data for logging or comparison

            // Update only the fields provided in the request
            if ($request->filled('name')) {
                $user->name = $request->name;
            }

            if ($request->filled('email')) {
                $user->email = $request->email;
            }

            if ($request->filled('phone')) {
                $user->phone = $request->phone;
            }

            if ($request->filled('password')) {
                $user->password = Hash::make($request->password);
            }

            if ($request->filled('gender')) {
                $user->gender = $request->gender;
            }

            if ($request->filled('company_id')) {
                $user->company_id = $request->company_id;
            }

            if ($request->has('mfa_status')) {
                $user->mfa_status = $request->mfa_status;
            }

            if ($request->filled('ttl')) {
                $user->ttl = abs($request->ttl);
            }

            if ($request->has('role_id')) {
                $role = Role::find($request->role_id);
                if ($role) {
                    $user->roles()->sync([$request->role_id]);
                }
            }

            if ($request->has('metadata') && is_array($request->metadata)) {
                $user->setMetadata($request->metadata);
            }

            $user->save();

            DB::commit();

            return UserResponseHandler::sendUpdatedResponse($user, $oldData);
        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('User patch error: ' . $e->getMessage());
            return response()->json([
                'message' => 'An error occurred',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update a user's password.
     * Expects: current_password, password, password_confirmation
     */
    public function updatePassword(Request $request, $id)
    {
        try {
            $validator = Validator::make($request->all(), [
                'current_password' => 'required|string',
                'password' => 'required|string|min:8|confirmed',
            ]);

            if ($validator->fails()) {
                return UserResponseHandler::sendErrorResponse($validator->errors()->first());
            }

            $user = User::find($id);

            if (!$user) {
                return UserResponseHandler::sendErrorResponse('User not found');
            }

            // Verify current password
            if (!Hash::check($request->current_password, $user->password)) {
                return UserResponseHandler::sendErrorResponse('Current password is incorrect');
            }

            DB::beginTransaction();

            $oldData = $user->replicate();

            $user->password = Hash::make($request->password);
            $user->save();

            DB::commit();

            return UserResponseHandler::sendUpdatedResponse($user, $oldData);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('User password update error: ' . $e->getMessage());
            return response()->json([
                'message' => 'An error occurred',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function destroy($id)
    {
        try {
            $user = User::find($id);

            if (!$user) {
                return UserResponseHandler::sendErrorResponse('User not found');
            }

            $user->delete();

            return UserResponseHandler::sendDeletedResponse($user);
        } catch (\Exception $e) {
            return UserResponseHandler::sendErrorResponse('An error occurred');
        }
    }

    public function validate_token()
    {
        $token = JWTAuth::getToken();

        try {
            // Attempt to parse and validate the token
            JWTAuth::setToken($token)->checkOrFail();

            // If valid, return a success response
            return response()->json([
                'message' => 'Token is valid.',
                'validation' => true,
            ], 200);
        } catch (TokenExpiredException $e) {
            return response()->json([
                'message' => 'Token has expired.',
                'validation' => false,
            ], 401);
        } catch (JWTException $e) {
            return response()->json([
                'message' => 'Invalid token.',
                'validation' => false,
            ], 401);
        }
    }
}
