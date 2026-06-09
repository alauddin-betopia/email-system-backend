<?php

namespace App\Http\Controllers\api\v1;

use App\Http\Controllers\Controller;
use  App\Http\Requests\CampaignRequest;
// use App\app\Http\Requests\UpdateCampaignRequest;
// use App\app\Http\Responses\CampaignResource;
use  App\Http\Services\CampaignService;
use App\Models\Campaign;
use  Illuminate\Http\Request;

class CampaignController extends Controller
{
        protected $CampaignService;

        public function __construct(CampaignService $CampaignService)
        {
                $this->CampaignService = $CampaignService;
        }

        public function index(Request $request)
        {
                return $this->CampaignService->index($request);
        }
        public function store(CampaignRequest $r)
        {
                return $this->CampaignService->create($r);
        }

        /**
         * Store campaign recipients
         */
        public function storeRecipients(Request $request, Campaign $campaign)
        {

                return $this->CampaignService->storeRecipients($request, $campaign);

                //         return response()->json([
                //                 'success' => true,
                //                 'message' => 'Recipients saved successfully!'
                //         ], 200);
                // } catch (Throwable $e) {
                //         DB::rollBack();
                //         Log::error('Failed to store recipients', [
                //                 'campaign_id' => $campaign->id,
                //                 'error' => $e->getMessage()
                //         ]);

                //         return response()->json([
                //                 'success' => false,
                //                 'message' => 'Failed to save recipients.'
                //         ], 500);
                // }
        }

        /**
         * Store campaign schedule
         */
        public function storeSchedule(Request $request, Campaign $campaign)
        {

                return $this->CampaignService->storeSchedule($request, $campaign);
        }

        public function updateSchedule(Request $request, Campaign $campaign)
        {
                return $this->CampaignService->updateSchedule($request, $campaign);
        }

        public function show($id)
        {
                return $this->CampaignService->show($id);
        }
        public function showCampaignRecipients(Request $request, $id)
        {
                return $this->CampaignService->showCampaignRecipients($request, $id);
        }
        public function update(CampaignRequest $r, $id)
        {
                return $this->CampaignService->update($r, $id);
        }
        public function destroy($id)
        {
                $this->CampaignService->destroy($id);
                return response()->json(['message' => 'Campaign deleted']);
        }
        public function download($campaignId, $filename)
        {
                return $this->CampaignService->download($campaignId, $filename);
        }
}
