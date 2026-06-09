<?php

namespace App\Http\Services;

use App\Http\Requests\NotificationRequest;

use App\Models\Notification;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use App\Http\Responses\NotificationResponseHandler;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;

class NotificationService
{
    public function index(Request $request)
    {
        try {
            $search = $request->input('search');

            $query = Notification::select(
                'notifications.id as id',
                'notifications.title as title',
                'notifications.body as body',
                'notifications.created_at as created_at',
                'users.name as created_by'
            )
                ->leftJoin('users', 'notifications.created_by', '=', 'users.id');

            if (!empty($search)) {
                $query->where(function ($q) use ($search) {
                    $q->where('notifications.title', 'ILIKE', "%$search%")
                        ->orWhere('notifications.body', 'ILIKE', "%$search%")
                        ->orWhere('users.name', 'ILIKE', "%$search%");
                });
            }

            $notifications = $query->orderBy('notifications.id', 'desc')->get();



            return NotificationResponseHandler::sendFetchedResponse($notifications);
        } catch (\Exception $e) {
            return NotificationResponseHandler::sendErrorResponse('An error occurred');
        }
    }


    // public function index()
    // {
    //     try {
    //         // $notifications = Notification::get();
    //         $query = Notification::select(
    //             'notifications.id as id',
    //             'notifications.title as title',
    //             'notifications.body as body',
    //             'notifications.created_at as created_at',
    //             'users.name as created_by'
    //         )
    //             ->leftJoin('users', 'notifications.created_by', '=', 'users.id')
    //             ->orderBy('notifications.id', 'desc');

    //         $notifications = $query->get();

    //         return NotificationResponseHandler::sendFetchedResponse($notifications);
    //     } catch (\Exception $e) {
    //         return NotificationResponseHandler::sendErrorResponse('An error occurred');
    //     }
    // }

    public function create(NotificationRequest $request)
    {
        try {
            DB::beginTransaction();

            $notification = new Notification();
            $notification->title                     = $request->title;
            $notification->body                     = $request->body;
            $notification->created_by                = $request->created_by;

            $notification->save();


            DB::commit();

            return NotificationResponseHandler::sendCreatedResponse($notification);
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
            $notification = Notification::find($id);

            if (!$notification) {
                return NotificationResponseHandler::sendErrorResponse('Notification not found');
            }

            return NotificationResponseHandler::sendFetchedResponse($notification);
        } catch (\Exception $e) {
            return NotificationResponseHandler::sendErrorResponse('An error occurred');
        }
    }

    public function update(NotificationRequest $request, $id)
    {
        try {
            $notification = Notification::find($id);
            $oldData = Notification::find($id);

            if (!$notification) {
                return NotificationResponseHandler::sendErrorResponse('Notification not found');
            }

            $notification->title                      = $request->title;
            $notification->body                      = $request->body;


            $notification->save();

            return NotificationResponseHandler::sendUpdatedResponse($notification, $oldData);
        } catch (\Exception $e) {
            return NotificationResponseHandler::sendErrorResponse('An error occurred');
        }
    }

    public function destroy($id)
    {
        try {
            $notification = Notification::find($id);

            if (!$notification) {
                return NotificationResponseHandler::sendErrorResponse('Notification not found');
            }

            $notification->delete();

            return NotificationResponseHandler::sendDeletedResponse($notification);
        } catch (\Exception $e) {
            return NotificationResponseHandler::sendErrorResponse('An error occurred');
        }
    }
}
