<?php

namespace App\Http\Controllers\api\v1;

use App\Http\Controllers\Controller;
use  App\Http\Requests\DepartmentRequest;
// use App\app\Http\Requests\UpdateDepartmentRequest;
// use App\app\Http\Responses\DepartmentResource;
use  App\Http\Services\DepartmentService;
use  Illuminate\Http\Request;

class DepartmentController extends Controller
{
    protected $DepartmentService;

    public function __construct(DepartmentService $DepartmentService) { 
            $this->DepartmentService = $DepartmentService; 
    }

    public function index(Request $request) { 
            return $this->DepartmentService->index($request); 
    }
    public function store(DepartmentRequest $r) { 
            return $this->DepartmentService->create($r); 
    }

    public function show($id) { 
            return $this->DepartmentService->show($id); 
    }
    public function update(DepartmentRequest $r, $id) { 
            return $this->DepartmentService->update($r, $id); 
    }
    public function destroy($id) { 
            $this->DepartmentService->destroy($id); 
            
            return response()->json(['message' => 'Department deleted']); 
    }
}