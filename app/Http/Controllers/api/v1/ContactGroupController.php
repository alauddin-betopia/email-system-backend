<?php

namespace App\Http\Controllers\api\v1;

use App\Http\Controllers\Controller;
use  App\Http\Requests\ContactGroupRequest;
// use App\app\Http\Requests\UpdateContactGroupRequest;
// use App\app\Http\Responses\ContactGroupResource;
use  App\Http\Services\ContactGroupService;
use App\Models\ContactGroup;
use  Illuminate\Http\Request;

class ContactGroupController extends Controller
{
    protected $ContactGroupService;

    public function __construct(ContactGroupService $ContactGroupService) { 
            $this->ContactGroupService = $ContactGroupService; 
    }

    public function index(Request $request) { 
            return $this->ContactGroupService->index($request); 
    }
    public function store(ContactGroupRequest $r) { 
            return $this->ContactGroupService->create($r); 
    }

    public function show($id) { 
            return $this->ContactGroupService->show($id); 
    }
    public function update(ContactGroupRequest $r, ContactGroup $id) { 
            return $this->ContactGroupService->update($r, $id); 
    }
    public function destroy($id) { 
            $this->ContactGroupService->destroy($id); 
            
            return response()->json(['message' => 'ContactGroup deleted']); 
    }
}