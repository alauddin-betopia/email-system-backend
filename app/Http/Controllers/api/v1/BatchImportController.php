<?php

namespace App\Http\Controllers\api\v1;

use App\Http\Controllers\Controller;
use  App\Http\Requests\BatchImportRequest;
// use App\app\Http\Requests\UpdateBatchImportRequest;
// use App\app\Http\Responses\BatchImportResource;
use  App\Http\Services\BatchImportService;
use  Illuminate\Http\Request;

class BatchImportController extends Controller
{
    protected $BatchImportService;

    public function __construct(BatchImportService $BatchImportService) { 
            $this->BatchImportService = $BatchImportService; 
    }

    public function index(Request $request) { 
            return $this->BatchImportService->index($request); 
    }

    public function store(BatchImportRequest $r) { 
            return $this->BatchImportService->create($r); 
    }

    public function show($id) { 
            return $this->BatchImportService->show($id); 
    }
    public function detail(Request $request, $id) { 
            return $this->BatchImportService->detail($request, $id); 
    }

    public function update(BatchImportRequest $r, $id) { 
            return $this->BatchImportService->update($id, $r); 
    }
    
    public function upload(BatchImportRequest $request)
    {
        return $this->BatchImportService->createFromUpload($request);
    }

    public function migrateBatch(Request $request)
    {
        return $this->BatchImportService->migrateBatch($request);
    }   

    public function destroy($id) { 
            $this->BatchImportService->delete($id); 
            
            return response()->json(['message' => 'BatchImport deleted']); 
    }
    
}