<?php

namespace App\Http\Controllers\api\v1;

use App\Http\Controllers\Controller;
use  App\Http\Requests\MembershipTypeRequest;
// use App\app\Http\Requests\UpdateMembershipTypeRequest;
// use App\app\Http\Responses\MembershipTypeResource;
use  App\Http\Services\MembershipTypeService;
use  Illuminate\Http\Request;

class MembershipTypeController extends Controller
{
    protected $MembershipTypeService;

    public function __construct(MembershipTypeService $MembershipTypeService) { 
            $this->MembershipTypeService = $MembershipTypeService; 
    }

    public function index(Request $request) { 
            return $this->MembershipTypeService->index($request); 
    }
    public function store(MembershipTypeRequest $r) { 
            return $this->MembershipTypeService->create($r); 
    }

    public function show($id) { 
            return $this->MembershipTypeService->show($id); 
    }
    public function update(MembershipTypeRequest $r, $id) { 
            return $this->MembershipTypeService->update($r, $id); 
    }
    public function destroy($id) { 
            $this->MembershipTypeService->destroy($id); 
            
            return response()->json(['message' => 'MembershipType deleted']); 
    }
}