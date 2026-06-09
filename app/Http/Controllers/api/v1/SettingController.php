<?php

namespace App\Http\Controllers\api\v1;

use App\Http\Controllers\Controller;
use  App\Http\Requests\SettingRequest;
// use App\app\Http\Requests\UpdateSettingRequest;
// use App\app\Http\Responses\SettingResource;
use  App\Http\Services\SettingService;
use  Illuminate\Http\Request;

class SettingController extends Controller
{
    protected $SettingService;

    public function __construct(SettingService $SettingService) { 
            $this->SettingService = $SettingService; 
    }

    public function index(Request $request) { 
            return $this->SettingService->index($request); 
    }
    public function store(SettingRequest $r) { 
            return $this->SettingService->create($r); 
    }

    public function show($id) { 
            return $this->SettingService->show($id); 
    }
    public function update(SettingRequest $r, $id) { 
            return $this->SettingService->update($id, $r); 
    }
    public function destroy($id) { 
           return $this->SettingService->destroy($id);             
    }
}