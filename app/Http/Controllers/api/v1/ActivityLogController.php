<?php

namespace App\Http\Controllers\api\v1;

use Illuminate\Http\Request;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\Hash;
use App\Http\Controllers\Controller;
use App\Http\Services\ActivityLogService;
use Illuminate\Http\Response;
use App\Http\Requests\ActivityLogRequest;




class ActivityLogController extends Controller
{

    protected $activityLogService;

    public function __construct(ActivityLogService $activityLogService)
    {
        $this->activityLogService = $activityLogService;
    }
    // Get all activityLogs
    public function index(Request $request)
    {
        $activityLogs = $this->activityLogService->index($request);

        // return response()->json($activityLogs);
        return $activityLogs;
    }
}
