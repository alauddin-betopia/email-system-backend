<?php

namespace App\Http\Controllers\api\v1;

use App\Http\Controllers\Controller;
use App\Http\Services\DatabaseBackupService;
use Illuminate\Http\Request;

class DatabaseBackupController extends Controller
{
    protected DatabaseBackupService $service;

    public function __construct(DatabaseBackupService $service)
    {
        $this->service = $service;
    }

    public function index(Request $request)
    {
        return $this->service->index($request);
    }

    public function show($id)
    {
        return $this->service->show($id);
    }

    public function triggerManual(Request $request)
    {
        return $this->service->triggerManual($request);
    }

    public function download($id)
    {
        return $this->service->download($id);
    }

    public function destroy($id)
    {
        return $this->service->destroy($id);
    }

    public function getSchedule()
    {
        return $this->service->getSchedule();
    }

    public function updateSchedule(Request $request)
    {
        return $this->service->updateSchedule($request);
    }
}
