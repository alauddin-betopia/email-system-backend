<?php

namespace App\Http\Controllers\api\v1;

use App\Http\Controllers\Controller;
use  App\Http\Requests\IntegrationRequest;
// use App\app\Http\Requests\UpdateIntegrationRequest;
// use App\app\Http\Responses\IntegrationResource;
use  App\Http\Services\IntegrationService;
use  Illuminate\Http\Request;

class IntegrationController extends Controller
{
    protected $IntegrationService;

    public function __construct(IntegrationService $IntegrationService) { 
            $this->IntegrationService = $IntegrationService; 
    }

    public function index(Request $request) { 
            return $this->IntegrationService->index($request); 
    }
    public function store(IntegrationRequest $r) { 
            return $this->IntegrationService->create($r); 
    }

    public function show($id) { 
            return $this->IntegrationService->show($id); 
    }
    public function update(IntegrationRequest $r, $id) { 
            return $this->IntegrationService->update($r, $id); 
    }
    public function destroy($id) { 
            return $this->IntegrationService->destroy($id);            
    }
}