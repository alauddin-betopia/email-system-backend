<?php

namespace App\Http\Controllers\api\v1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\CandidateTypeRequest;
use App\Http\Services\CandidateTypeService;

class CandidateTypeController extends Controller
{
    protected $candidateTypeService;

    public function __construct(CandidateTypeService $candidateTypeService)
    {
        $this->candidateTypeService = $candidateTypeService;
    }

    public function index(Request $request) { 
            return $this->candidateTypeService->index($request); 
    }

    public function store(CandidateTypeRequest $request)
    {
        $candidateType = $this->candidateTypeService->create($request);
        return $candidateType;
    }
    public function show($id) { 
            return $this->candidateTypeService->show($id); 
    }
    public function update(CandidateTypeRequest $r, $id) { 
            return $this->candidateTypeService->update($r, $id); 
    }
    public function destroy($id) { 
            $this->candidateTypeService->destroy($id); 
            return response()->json(['message' => 'Candidate deleted']); 
    }
}
