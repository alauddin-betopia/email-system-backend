<?php

namespace App\Http\Controllers\api\v1;

use App\Http\Controllers\Controller;
use App\Http\Services\StatusService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class StatusController extends Controller
{
        protected $statusService;

        public function __construct(StatusService $statusService)
        {
                $this->statusService = $statusService;
        }

        public function getAllStatusByVoterId(Request $request){
                $response = $this->statusService->getAllStatusByVoterId($request->voter_id);
                
                return $response;
        }

        public function activateSix(Request $request)
        {
                $request->validate(['uuid' => 'required|uuid']);
                $response = $this->statusService->activateSixDigitKey($request->uuid);
                return response()->json($response, $response['status'] ? 200 : 400);
        }

        public function activateEight(Request $request)
        {
                $request->validate(['uuid' => 'required|uuid']);
                $response = $this->statusService->activateEightDigitKey($request->uuid);
                return response()->json($response, $response['status'] ? 200 : 400);
        }


        public function toggleSixDigitKey(Request $request)
        {
                $validated = $request->validate([
                        'uuid' => 'required|uuid',
                        'status' => 'required|boolean',
                        'user_id' => 'required|integer',
                ]);

                $response = $this->statusService->toggleSixDigitKey($validated);

                return response()->json(
                        $response,
                        $response['status'] ? Response::HTTP_OK : Response::HTTP_BAD_REQUEST
                );
        }

        /**
         * Toggle activation status for 8-digit secret key
         */
        public function toggleEightDigitKeyPrintToggle(Request $request)
        {
                $validated = $request->validate([
                        'uuid' => 'required|uuid',
                        'status' => 'required|boolean',
                        'user_id' => 'required|integer',
                ]);

                $response = $this->statusService->toggleEightDigitKeyPrintToggle($validated);

                return response()->json(
                        $response,
                        $response['status'] ? Response::HTTP_OK : Response::HTTP_BAD_REQUEST
                );
        }

        public function setBallotPrint(Request $request)
        {
                $response = $this->statusService->setBallotPrint($request->all());
                return response()->json($response, $response['status'] ? Response::HTTP_OK : Response::HTTP_BAD_REQUEST);
        }
}
