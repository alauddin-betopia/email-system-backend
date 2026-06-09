<?php

namespace App\Http\Controllers\api\v1;

use App\Http\Controllers\Controller;
use  App\Http\Requests\DesignationRequest;
// use App\app\Http\Requests\UpdateDesignationRequest;
// use App\app\Http\Responses\DesignationResource;
use  App\Http\Services\DesignationService;
use  Illuminate\Http\Request;

class DesignationController extends Controller
{
    protected $DesignationService;

    public function __construct(DesignationService $DesignationService) { 
            $this->DesignationService = $DesignationService; 
    }

    public function index(Request $request) { 
            return $this->DesignationService->index($request); 
    }
    public function store(DesignationRequest $r) { 
            return $this->DesignationService->create($r); 
    }

    public function show($id) { 
            return $this->DesignationService->show($id); 
    }
    public function update(DesignationRequest $r, $id) { 
            return $this->DesignationService->update($r, $id); 
    }
    public function destroy($id) { 
            $this->DesignationService->destroy($id); 
            
            return response()->json(['message' => 'Designation deleted']); 
    }
}