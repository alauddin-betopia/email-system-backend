<?php

namespace App\Http\Controllers\api\v1;

use App\Http\Controllers\Controller;
use  App\Http\Requests\ContactRequest;
// use App\app\Http\Requests\UpdateContactRequest;
// use App\app\Http\Responses\ContactResource;
use  App\Http\Services\ContactService;
use  Illuminate\Http\Request;

class ContactController extends Controller
{
    protected $ContactService;

    public function __construct(ContactService $ContactService) { 
            $this->ContactService = $ContactService; 
    }

    public function index(Request $request) { 
            return $this->ContactService->index($request); 
    }
    public function store(ContactRequest $r) { 
            return $this->ContactService->create($r); 
    }

    public function show($id) { 
            return $this->ContactService->show($id); 
    }
    public function update(ContactRequest $r, $id) { 
            return $this->ContactService->update($r, $id); 
    }

    public function bulkDelete(Request $request)
    {
        // Validate request
        $request->validate([
            'ids' => 'required|array|min:1',
            'ids.*' => 'integer|exists:contacts,id',
        ]);

        return $this->ContactService->bulkDelete($request->ids);
    }

    public function destroy($id) { 
            $this->ContactService->destroy($id); 
            
            return response()->json(['message' => 'Contact deleted']); 
    }

//     public function restoreAll() { 
//             $this->ContactService->restoreAll(); 
            
//             return response()->json(['message' => 'Contact restored']); 
//     }
}