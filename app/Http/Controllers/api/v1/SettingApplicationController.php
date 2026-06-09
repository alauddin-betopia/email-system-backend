<?php

namespace App\Http\Controllers\api\v1;

use App\Http\Controllers\Controller;
use  App\Http\Requests\SettingApplicationRequest;
// use App\app\Http\Requests\UpdateSettingApplicationRequest;
// use App\app\Http\Responses\SettingApplicationResource;
use  App\Http\Services\SettingApplicationService;
use  Illuminate\Http\Request;

class SettingApplicationController extends Controller
{
    protected $SettingApplicationService;

    public function __construct(SettingApplicationService $SettingApplicationService) { 
            $this->SettingApplicationService = $SettingApplicationService; 
    }

    public function index(Request $request) { 
            return $this->SettingApplicationService->index($request); 
    }
    public function store(SettingApplicationRequest $r) { 
            return $this->SettingApplicationService->create($r); 
    }

    public function show($id) { 
            return $this->SettingApplicationService->show($id); 
    }
    public function update(SettingApplicationRequest $r, $id) { 
            return $this->SettingApplicationService->update($r, $id); 
    }
    public function destroy($id) { 
           return $this->SettingApplicationService->destroy($id); 
            
    }
}