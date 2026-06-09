<?php

namespace App\Http\Controllers\api\v1;

use App\Http\Controllers\Controller;
use  App\Http\Requests\MetadataRequest;
// use App\app\Http\Requests\UpdateMetadataRequest;
// use App\app\Http\Responses\MetadataResource;
use  App\Http\Services\MetadataService;
use  Illuminate\Http\Request;

class MetadataController extends Controller
{
    protected $MetadataService;

    public function __construct(MetadataService $MetadataService) { 
            $this->MetadataService = $MetadataService; 
    }

    public function index(Request $request) { 
            return $this->MetadataService->index($request); 
    }
    public function store(MetadataRequest $r) { 
            return $this->MetadataService->create($r); 
    }

    public function show($id) { 
            return $this->MetadataService->show($id); 
    }
    public function update(MetadataRequest $r, $id) { 
            return $this->MetadataService->update($id, $r); 
    }
    public function destroy($id) { 
            $this->MetadataService->delete($id); 
            
            return response()->json(['message' => 'Metadata deleted']); 
    }
}