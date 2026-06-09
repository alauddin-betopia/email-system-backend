<?php

namespace App\Http\Controllers\api\v1;

use App\Http\Controllers\Controller;
use  App\Http\Requests\BatchImportDetailRequest;
// use App\app\Http\Requests\UpdateBatchImportDetailRequest;
// use App\app\Http\Responses\BatchImportDetailResource;
use  App\Http\Services\BatchImportDetailService;
use  Illuminate\Http\Request;

class BatchImportDetailController extends Controller
{
    protected $BatchImportDetailService;

    public function __construct(BatchImportDetailService $BatchImportDetailService) { 
            $this->BatchImportDetailService = $BatchImportDetailService; 
    }

    public function index(Request $request) { 
            return $this->BatchImportDetailService->index($request); 
    }
    public function store(BatchImportDetailRequest $r) { 
            return $this->BatchImportDetailService->create($r); 
    }

    public function show($id) { 
            return $this->BatchImportDetailService->show($id); 
    }
    public function update(BatchImportDetailRequest $r, $id) { 
            return $this->BatchImportDetailService->update($r, $id); 
    }
    public function destroy($id) { 
            $this->BatchImportDetailService->delete($id); 
            
            return response()->json(['message' => 'BatchImportDetail deleted']); 
    }
}