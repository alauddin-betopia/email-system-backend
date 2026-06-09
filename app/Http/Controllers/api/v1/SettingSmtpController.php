<?php

namespace App\Http\Controllers\api\v1;

use App\Http\Controllers\Controller;
use  App\Http\Requests\SettingSmtpRequest;
// use App\app\Http\Requests\UpdateSettingSmtpRequest;
// use App\app\Http\Responses\SettingSmtpResource;
use  App\Http\Services\SettingSmtpService;
use  Illuminate\Http\Request;

class SettingSmtpController extends Controller
{
    protected $SettingSmtpService;

    public function __construct(SettingSmtpService $SettingSmtpService) { 
            $this->SettingSmtpService = $SettingSmtpService; 
    }

    public function index(Request $request) { 
            return $this->SettingSmtpService->index($request); 
    }
    public function store(SettingSmtpRequest $r) { 
            return $this->SettingSmtpService->create($r); 
    }

    public function show($id) { 
            return $this->SettingSmtpService->show($id); 
    }
    public function update(SettingSmtpRequest $r, $id) { 
            return $this->SettingSmtpService->update($r, $id); 
    }
    public function destroy($id) { 
            return $this->SettingSmtpService->destroy($id);             
    }
}