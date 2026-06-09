<?php

namespace App\Http\Services;

use App\Http\Requests\ActivityLogRequest;

use App\Models\ActivityLog;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use App\Http\Responses\ActivityLogResponseHandler;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;

class ActivityLogService
{


    public function index(Request $request)
    {
        try {
            $perPage = $request->input('perPage', 21);
            $search = $request->input('search');
            $event = $request->input('actionValue');
            $user = $request->input('user'); // filter by user name
            $logName = $request->input('log_name'); // filter by log_name
            $subjectType = $request->input('subject_type'); // filter by subject_type
            $dateFrom = $request->input('date_from'); // filter created_at from
            $dateTo = $request->input('date_to'); // filter created_at to

            $query = ActivityLog::select(
                'activity_log.id as id',
                'activity_log.log_name as log_name',
                'activity_log.event as event',
                'activity_log.description as description',
                'activity_log.subject_type as subject_type',
                'activity_log.properties as properties',
                'activity_log.created_at as created_at',
                'users.name as user'
            )
                ->leftJoin('users', 'activity_log.causer_id', '=', 'users.id');

            // Filter by event
            if (is_array($event) && isset($event['value'])) {
                if ($event['value'] !== 'all') {
                    $query->where('activity_log.event', $event['value']);
                }
            } elseif (is_string($event) && $event !== 'all') {
                $query->where('activity_log.event', $event);
            }

            // Filter by user name
            if (!empty($user)) {
                $query->where('users.name', 'ILIKE', "%$user%");
            }

            // Filter by log_name
            if (!empty($logName)) {
                $query->where('activity_log.log_name', 'ILIKE', "%$logName%");
            }

            // Filter by subject_type
            if (!empty($subjectType)) {
                $query->where('activity_log.subject_type', 'ILIKE', "%$subjectType%");
            }

            // Filter by date range
            if (!empty($dateFrom)) {
                $query->whereDate('activity_log.created_at', '>=', $dateFrom);
            }

            if (!empty($dateTo)) {
                $query->whereDate('activity_log.created_at', '<=', $dateTo);
            }

            // General search across multiple fields
            if (!empty($search)) {
                $query->where(function ($q) use ($search) {
                    $q->where('activity_log.log_name', 'ILIKE', "%$search%")
                        ->orWhere('activity_log.event', 'ILIKE', "%$search%")
                        ->orWhere('activity_log.description', 'ILIKE', "%$search%")
                        ->orWhere('activity_log.subject_type', 'ILIKE', "%$search%")
                        ->orWhere('activity_log.properties', 'ILIKE', "%$search%")
                        ->orWhere('users.name', 'ILIKE', "%$search%");
                });
            }

            $activityLogs = $query->orderBy('activity_log.id', 'desc')->paginate($perPage);

            return ActivityLogResponseHandler::sendFetchedResponse($activityLogs);
        } catch (\Exception $e) {
            return ActivityLogResponseHandler::sendErrorResponse('An error occurred: ' . $e->getMessage());
        }
    }


    // public function index(Request $request)
    // {

    //     try {
    //         $search = $request->input('search');
    //         $event = $request->input('actionValue');



    //         $perPage = $request->input('perPage', 21);
    //         // $page = $request->input('page', 1);

    //         $query = ActivityLog::select(
    //             'activity_log.id as id',
    //             'activity_log.log_name as log_name',
    //             'activity_log.event as event',
    //             'activity_log.description as description',
    //             'activity_log.subject_type as subject_type',
    //             'activity_log.properties as properties',
    //             'activity_log.created_at as created_at',
    //             'users.name as user'
    //         )
    //             ->leftJoin('users', 'activity_log.causer_id', '=', 'users.id');

    //         if (is_array($event) && isset($event['value'])) {
    //             if ($event['value'] !== 'all') {
    //                 $query->where('activity_log.event', $event['value']);
    //             }
    //         } elseif (is_string($event) && $event !== 'all') {
    //             $query->where('activity_log.event', $event);
    //         }


    //         if (!empty($search)) {
    //             $query->where(function ($q) use ($search) {
    //                 $q->where('activity_log.log_name', 'ILIKE', "%$search%")
    //                     ->orWhere('activity_log.event', 'ILIKE', "%$search%")
    //                     ->orWhere('activity_log.description', 'ILIKE', "%$search%")
    //                     ->orWhere('activity_log.subject_type', 'ILIKE', "%$search%")
    //                     ->orWhere('activity_log.properties', 'ILIKE', "%$search%")
    //                     ->orWhere('users.name', 'ILIKE', "%$search%");
    //             });
    //         }

    //         // $activityLogs = $query->orderBy('activity_log.id', 'desc')->get();
    //         $activityLogs = $query->orderBy('activity_log.id', 'desc')->paginate($perPage);
    //         // $activityLogs = $query->orderBy('activity_log.id', 'desc')->paginate($perPage, ['*'], 'page', $page);


    //         return ActivityLogResponseHandler::sendFetchedResponse($activityLogs);
    //     } catch (\Exception $e) {
    //         return ActivityLogResponseHandler::sendErrorResponse('An error occurred' . $e->getMessage());
    //     }
    // }
}
