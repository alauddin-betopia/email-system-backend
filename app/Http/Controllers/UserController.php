<?php

namespace App\Http\Controllers;

use App\Helper\GlobalResponse;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function store(Request $request)
    {
        DB::beginTransaction();

        try {

            $user = new User();

            $user->name = $request->input('name');
            $user->email = $request->input('email');
            $user->phone = $request->input('phone');
            
           if ($request->hasFile('image')) {
                
                $user->image =GlobalResponse::uploadImage($request->file('image'), 'logo', '', '');
                
            } else {
                $user->image = null;
                $user->image_url = null;
            }

            $user->password = Hash::make($request->input('password'));

            $user->save();

            DB::commit();

            return response()->json([
                'user' => $user,
                'message' => 'Store successful',
                'status' => '200'
            ]);

        } catch (\Throwable $throwable) {

            DB::rollBack();

            throw new \Exception($throwable->getMessage(), $throwable->getCode());
        }
    }
}