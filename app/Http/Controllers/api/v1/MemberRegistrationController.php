<?php

namespace App\Http\Controllers\api\v1;

use App\Http\Controllers\Controller;
use  App\Http\Requests\MemberRegistrationRequest;
// use App\app\Http\Requests\UpdateMemberRegistrationRequest;
use App\Models\MemberImportLog;
use Maatwebsite\Excel\Facades\Excel;
use  App\Http\Services\MemberRegistrationService;
use App\Imports\MemberRegistrationImport;
use App\Imports\MemberValidationImport;
use App\Jobs\ProcessMemberExcel;
use Illuminate\Support\Facades\Log;
use  Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class MemberRegistrationController extends Controller
{
        protected $MemberRegistrationService;

        public function __construct(MemberRegistrationService $MemberRegistrationService)
        {
                $this->MemberRegistrationService = $MemberRegistrationService;
        }

        public function index(Request $request)
        {
                return $this->MemberRegistrationService->index($request);
        }

        public function indexPollingView(Request $request)
        {
                return $this->MemberRegistrationService->indexPollingView($request);
        }
        
        public function store(MemberRegistrationRequest $r)
        {
                return $this->MemberRegistrationService->create($r);
        }

        public function createFromAdminPanel(MemberRegistrationRequest $r)
        {
                return $this->MemberRegistrationService->createFromAdminPanel($r);
        }

        public function show($id)
        {
                return $this->MemberRegistrationService->show($id);
        }

        public function update(MemberRegistrationRequest $r, $id)
        {
                return $this->MemberRegistrationService->update($r, $id);
        }


        public function verifyPaymentStripe(Request $request)
        {
                return $this->MemberRegistrationService->verifyPaymentStripe($request);
        }

        public function getPaymentTransactions(Request $request)
        {
                return $this->MemberRegistrationService->getPaymentTransactions($request);
        }

        public function getPaymentTransactionsByMemberId($id)
        {
                return $this->MemberRegistrationService->getPaymentTransactionsByMemberId($id);
        }
        /**
         * Check for composite duplicate: first_name + last_name + national_id
         * Expects JSON: { first_name, last_name, national_id }
         */
        public function checkDuplicate(Request $request)
        {
                // Basic validation
                $request->validate([
                        'first_name' => 'required|string|max:255',
                        'last_name' => 'required|string|max:255',
                        'national_id' => 'required|string|max:50',
                ]);

                return $this->MemberRegistrationService->checkCompositeDuplicate($request);
        }

        public function destroy($id)
        {
                $this->MemberRegistrationService->destroy($id);
                return response()->json(['message' => 'MemberRegistration deleted']);
        }

        public function bulkUpdate(Request $request)
        {
                return $this->MemberRegistrationService->bulkUpdate($request);
        }
        
        public function import(Request $request)
        {
                $request->validate([
                        'file' => 'required|mimes:xlsx,xls,csv|max:10240', // max 10MB
                ]);

                $file = $request->file('file');

                try {
                        // Step 1: Pre-validate all rows before inserting
                        // $validatorImport = new MemberValidationImport();
                        // Excel::import($validatorImport, $file);

                        // if (!empty($validatorImport->errors)) {
                        //         return response()->json([
                        //                 'success' => false,
                        //                 'errors' => $validatorImport->errors,
                        //                 'message' => 'Validation failed. Please fix the errors and try again.'
                        //         ], 422);
                        // }

                        

                        $user = auth()->user();

                        Log::info('Importing member registrations by user: ' . ($user ? $user->panel_id : 'Panel User'));

                        // Step 2: Proceed with actual import only if validation passed
                        Excel::import(new MemberRegistrationImport, $file, $user);

                        return response()->json([
                                'success' => true,
                                'message' => 'Member registrations imported successfully.'
                        ]);
                } catch (ValidationException $e) {
                        return response()->json([
                                'success' => false,
                                'errors' => $e->errors(),
                                // 'message' => $import
                        ], 422);
                } catch (\Exception $e) {
                        // Catch-all for unexpected errors
                        return response()->json([
                                'success' => false,
                                'message' => $e->getMessage()
                        ], 500);
                }
        }


        public function createPaymentIntent(Request $request)
        {
                return $this->MemberRegistrationService->createPaymentIntent($request);
        }

        public function generateRegistrationPdf($memberId)
        {
                return $this->MemberRegistrationService->generateRegistrationPdf($memberId);
        }

        public function generateMemberListPdf(Request $request)
        {
                return $this->MemberRegistrationService->generateMemberListPdf($request);
        }

        public function generateMemberListPdfMember(Request $request)
        {
                return $this->MemberRegistrationService->generateMemberListPdfMember($request);
        }


        // public function sendRegistrationEmail(Request $request, $id){
        //         return $this->MemberRegistrationService->sendRegistrationConfirmationEmail($id);
        // }

        public function sendRegistrationEmail(Request $request)
        {

                $sent = $this->MemberRegistrationService->sendRegistrationConfirmationEmail($request);

                return $sent;
                if ($sent) {
                        return response()->json([
                                'success' => true,
                                'message' => 'Registration email sent successfully!'
                        ], 200);
                }

                return response()->json([
                        'success' => false,
                        'message' => 'Failed to send email. Check logs for details.'
                ], 500);
        }

        public function handleWebhook(Request $request)
        {
                return $this->MemberRegistrationService->handleWebhook($request);
        }


        public function getDataUUID($uuid)
        {
                return $this->MemberRegistrationService->show($uuid);
        }
}
