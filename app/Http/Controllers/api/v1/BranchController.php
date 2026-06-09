<?php

namespace App\Http\Controllers\api\v1;

use App\Http\Controllers\Controller;
use  App\Http\Requests\BranchRequest;
// use App\app\Http\Requests\UpdateBranchRequest;
// use App\app\Http\Responses\BranchResource;
use  App\Http\Services\BranchService;
use  Illuminate\Http\Request;

class BranchController extends Controller
{
    protected $BranchService;

    public function __construct(BranchService $BranchService) { 
            $this->BranchService = $BranchService; 
    }

    public function index(Request $request) { 
            return $this->BranchService->index($request); 
    }
    public function store(BranchRequest $r) { 
            return $this->BranchService->create($r); 
    }

    public function show($id) { 
            return $this->BranchService->show($id); 
    }
    public function update(BranchRequest $r, $id) { 
            return $this->BranchService->update($r, $id); 
    }
    public function destroy($id) { 
            $this->BranchService->destroy($id); 
            return response()->json(['message' => 'Branch deleted']); 
    }
}