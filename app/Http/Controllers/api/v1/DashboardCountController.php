<?php

namespace App\Http\Controllers\api\v1;

use App\Http\Controllers\Controller;
use  App\Http\Services\DashboardCountService;
use Illuminate\Http\Request;

class DashboardCountController extends Controller
{
    protected $dashboard;

    public function __construct(DashboardCountService $dashboard)
    {
        $this->dashboard = $dashboard;
    }

    public function getCounts()
    {
        return response()->json([
            'message' => 'Dashboard counts fetched successfully',
            'data' => $this->dashboard->getAllCounts()
        ]);
    }

    public function increment(Request $request)
    {
        $type = $request->type; // e.g., castedVotes, activeDevices, etc.

        switch($type) {
            case 'castedVotes':
                $this->dashboard->incrementCastedVote();
                break;
            case 'manualVotes':
                $this->dashboard->incrementManualVote();
                break;
            case 'manualBallotPrints':
                $this->dashboard->incrementManualBallotPrint();
                break;
            case '6DigitSecretKeysActivated':
                $this->dashboard->increment6DigitSecretKey();
                break;
            case '8DigitSecretKeysActivated':
                $this->dashboard->increment8DigitSecretKey();
                break;
            case 'activeDevices':
                $this->dashboard->incrementActiveDevice();
                break;
            case 'blockedDevices':
                $this->dashboard->incrementBlockedDevice();
                break;
            case 'printJobsPending':
                $this->dashboard->incrementPrintJobCount('pending');
                break;
            case 'printJobsDone':
                $this->dashboard->incrementPrintJobCount('done');
                break;
            default:
                return response()->json(['message' => 'Invalid type'], 400);
        }

        return response()->json(['message' => 'Count incremented successfully']);
    }
}
