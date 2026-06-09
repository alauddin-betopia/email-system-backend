<?php

namespace App\Http\Controllers\api\v1;

use App\Http\Controllers\Controller;
use  App\Http\Requests\CompanyRequest;
// use App\app\Http\Requests\UpdateCompanyRequest;
// use App\app\Http\Responses\CompanyResource;
use  App\Http\Services\CompanyService;
use  Illuminate\Http\Request;

class CompanyController extends Controller
{
    protected $CompanyService;

    public function __construct(CompanyService $CompanyService) { 
            $this->CompanyService = $CompanyService; 
    }

    public function index(Request $request) { 
            return $this->CompanyService->index($request); 
    }
    public function store(CompanyRequest $r) { 
            return $this->CompanyService->create($r); 
    }

    public function show($id) { 
            return $this->CompanyService->show($id); 
    }
    public function update(CompanyRequest $r, $id) { 
            return $this->CompanyService->update($r, $id); 
    }
    public function destroy($id) { 
            $this->CompanyService->destroy($id); 
            
            return response()->json(['message' => 'Company deleted']); 
    }
}