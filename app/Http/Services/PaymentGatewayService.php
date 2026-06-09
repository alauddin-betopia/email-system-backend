<?php

namespace App\Http\Services;

use App\Http\Enums\SystemMessages;
use App\Http\Requests\PaymentGatewayRequest;
use App\Http\Responses\PaymentGatewayResponseHandler;
use App\Models\PaymentGateway;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Crypt;
use App\Http\Controllers\Helpers\Helper;
use Illuminate\Database\QueryException;
use Illuminate\Support\Str;
use App\Helper\EncryptionHelper;

class PaymentGatewayService
{
    public function create(PaymentGatewayRequest $request)
    {
        try {
            DB::beginTransaction();

            $paymentGateway = new PaymentGateway();
            $paymentGateway->uuid = (string) Str::uuid();
            $paymentGateway->user_id = $request->user_id ?? null;
            $paymentGateway->gateway_name = $request->gateway_name ?? null;
            $paymentGateway->label = $request->label ?? null;

            // Handle credentials as array or JSON string
            $credentials = $request->credentials;
            if (is_array($credentials)) {
                $credentialsArray = $credentials;
            } elseif (is_string($credentials)) {
                $credentialsArray = json_decode($credentials, true);
            } else {
                $credentialsArray = [];
            }

            // Encrypt each field individually if credentials is an array
            if (is_array($credentialsArray)) {
                foreach ($credentialsArray as $key => $value) {
                    $credentialsArray[$key] = EncryptionHelper::encrypt($value);
                }
                $paymentGateway->credentials = json_encode($credentialsArray);
            } else {
                $paymentGateway->credentials = null;
            }

            $paymentGateway->is_active = $request->is_active ?? true;
            $paymentGateway->is_default = $request->is_default ?? false;
            $paymentGateway->mode = $request->mode ?? 'live';
            $paymentGateway->save();

            // Generate custom code
            $paymentGateway->code = Helper::generateFormattedID(strtoupper(substr('PaymentGateway', 0, 4)), $paymentGateway->id);
            $paymentGateway->save();

            DB::commit();


            // Decrypt credentials for response (return as array)
            if ($paymentGateway->credentials) {
                $decrypted = [];
                $encArray = json_decode($paymentGateway->credentials, true);
                if (is_array($encArray)) {
                    foreach ($encArray as $key => $value) {
                        $decrypted[$key] = EncryptionHelper::decrypt($value);
                    }
                }
                $paymentGateway->credentials = $decrypted;
            } else {
                $paymentGateway->credentials = null;
            }

            return PaymentGatewayResponseHandler::sendCreatedResponse($paymentGateway);
        } catch (QueryException $e) {
            DB::rollBack();

            // Check if it's a unique constraint violation
            if ($e->getCode() === '23505') { // PostgreSQL unique violation
                return response()->json([
                    'message' => 'This Payment Gateway Name already exists',
                ], 422);
            }

            \Log::error('PaymentGateway creation error: ' . $e->getMessage());
            return response()->json([
                'message' => 'An error occurred',
                'error' => $e->getMessage()
            ], 500);
        } catch (\Exception $e) {
            DB::rollBack();

            \Log::error('PaymentGateway creation error: ' . $e->getMessage());
            return response()->json([
                'message' => 'An error occurred',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function index(Request $request)
    {
        try {
            $perPage = $request->get('per_page', 10);
            $search = $request->get('search', '');

            $data = PaymentGateway::when($search, function ($query, $search) {
                return $query->where('gateway_name', 'ILIKE', "%{$search}%")
                    ->orWhere('label', 'ILIKE', "%{$search}%")
                    ->orWhere('code', 'ILIKE', "%{$search}%");
            })->paginate($perPage);

            // Decrypt credentials for each item in the paginated collection
            $data->getCollection()->transform(function ($item) {
                if ($item->credentials) {
                    $decrypted = [];
                    $encArray = json_decode($item->credentials, true);

                    if (is_array($encArray)) {
                        foreach ($encArray as $key => $value) {
                            $decrypted[$key] = $value;
                            // $decrypted[$key] = EncryptionHelper::decrypt($value);
                        }
                    } else {
                        // fallback if credentials is stored as simple encrypted string
                        $decrypted = $item->credentials;
                    }

                    $item->credentials = $decrypted;
                } else {
                    $item->credentials = null;
                }

                return $item;
            });

            return PaymentGatewayResponseHandler::sendFetchedResponse($data);
        } catch (\Exception $e) {
            \Log::error('PaymentGateway fetch error', [
                'exception' => $e,
            ]);

            return PaymentGatewayResponseHandler::sendErrorResponse(
                'An error occurred '.$e,
                400
            );
        }
    }


    public function show($id)
    {
        try {
            $paymentGateway = PaymentGateway::find($id);
            if (!$paymentGateway) {
                return PaymentGatewayResponseHandler::sendErrorResponse('PaymentGateway not found');
            }

            // Decrypt credentials if stored as JSON array
            if ($paymentGateway->credentials) {
                $decrypted = [];
                $encArray = json_decode($paymentGateway->credentials, true);
                if (is_array($encArray)) {
                    foreach ($encArray as $key => $value) {
                        $decrypted[$key] = $value;
                        // $decrypted[$key] = EncryptionHelper::decrypt($value);
                    }
                } else {
                    // fallback if it was stored as simple encrypted string
                    $decrypted = EncryptionHelper::decrypt($paymentGateway->credentials);
                }
                $paymentGateway->credentials = $decrypted;
            }

            return PaymentGatewayResponseHandler::sendFetchedResponse($paymentGateway);
        } catch (\Exception $e) {
            \Log::error('PaymentGateway show error: ' . $e->getMessage());
            return PaymentGatewayResponseHandler::sendErrorResponse('An error occurred');
        }
    }

    public function update(PaymentGatewayRequest $request, $id)
    {
        try {
            $paymentGateway = PaymentGateway::find($id);
            if (!$paymentGateway) {
                return PaymentGatewayResponseHandler::sendErrorResponse('PaymentGateway not found');
            }

            $paymentGateway->user_id = $request->user_id ?? $paymentGateway->user_id;
            $paymentGateway->gateway_name = $request->gateway_name ?? $paymentGateway->gateway_name;
            $paymentGateway->label = $request->label ?? $paymentGateway->label;

            // Encrypt updated credentials if provided (handle array or JSON string)
            if ($request->credentials) {
                $credentials = $request->credentials;
                if (is_array($credentials)) {
                    $credentialsArray = $credentials;
                } elseif (is_string($credentials)) {
                    $credentialsArray = json_decode($credentials, true);
                } else {
                    $credentialsArray = [];
                }

                if (is_array($credentialsArray)) {
                    foreach ($credentialsArray as $key => $value) {
                        // $credentialsArray[$key] = EncryptionHelper::encrypt($value);
                        $credentialsArray[$key] = $value;
                    }
                    $paymentGateway->credentials = json_encode($credentialsArray);
                } else {
                    $paymentGateway->credentials = null;
                }
            }

            $paymentGateway->is_active = $request->is_active ?? $paymentGateway->is_active;
            $paymentGateway->is_default = $request->is_default ?? $paymentGateway->is_default;
            $paymentGateway->mode = $request->mode ?? $paymentGateway->mode;

            try {
                $paymentGateway->save();
            } catch (QueryException $e) {
                if ($e->getCode() === '23505') {
                    return response()->json([
                        'message' => 'This Payment Gateway Name already exists for the user in this mode',
                    ], 422);
                }
                throw $e;
            }

            // Decrypt credentials for response
            if ($paymentGateway->credentials) {
                $decrypted = [];
                $encArray = json_decode($paymentGateway->credentials, true);
                if (is_array($encArray)) {
                    foreach ($encArray as $key => $value) {
                        $decrypted[$key] = $value;
                        // $decrypted[$key] = EncryptionHelper::decrypt($value);
                    }
                } else {
                    $decrypted = $paymentGateway->credentials;
                    // $decrypted = EncryptionHelper::decrypt($paymentGateway->credentials);
                }
                $paymentGateway->credentials = $decrypted;
            }

            return PaymentGatewayResponseHandler::sendUpdatedResponse($paymentGateway);
        } catch (\Exception $e) {
            \Log::error('PaymentGateway update error: ' . $e->getMessage());
            return PaymentGatewayResponseHandler::sendErrorResponse('An error occurred '.$e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            $paymentGateway = PaymentGateway::find($id);
            if (!$paymentGateway) {
                return PaymentGatewayResponseHandler::sendErrorResponse('PaymentGateway not found');
            }
            $paymentGateway->delete();
            return PaymentGatewayResponseHandler::sendDeletedResponse($paymentGateway);
        } catch (\Exception $e) {
            \Log::error('PaymentGateway delete error: ' . $e->getMessage());
            return PaymentGatewayResponseHandler::sendErrorResponse('An error occurred');
        }
    }
}

// -------------------------------------------

// namespace App\Http\Services;

// use App\Http\Enums\SystemMessages;
// use App\Http\Requests\PaymentGatewayRequest;
// use App\Http\Responses\PaymentGatewayResponseHandler;
// use App\Models\PaymentGateway;
// use Illuminate\Http\Request;
// use Illuminate\Support\Facades\DB;
// use App\Http\Controllers\Helpers\Helper;
// use Illuminate\Support\Str;

// class PaymentGatewayService
// {
//     public function create(PaymentGatewayRequest $request)
//     {
//         try {
//             DB::beginTransaction();

//             $paymentGateway = new PaymentGateway();
//             $paymentGateway->uuid = (string) Str::uuid();
//                         $paymentGateway->user_id = $request->user_id ?? null;
//             $paymentGateway->gateway_name = $request->gateway_name ?? null;
//             $paymentGateway->label = $request->label ?? null;
//             $paymentGateway->credentials = $request->credentials ?? null;
//             $paymentGateway->is_active = $request->is_active ?? null;
//             $paymentGateway->is_default = $request->is_default ?? null;
//             $paymentGateway->mode = $request->mode ?? null;
//             $paymentGateway->save();

//             // Example custom ID generation
//             $paymentGateway->code = Helper::generateFormattedID(strtoupper(substr('PaymentGateway',0,4)), $paymentGateway->id);
//             $paymentGateway->save();

//             DB::commit();
//             return PaymentGatewayResponseHandler::sendCreatedResponse($paymentGateway);
//         } catch (\Exception $e) {
//             \Log::error('PaymentGateway creation error: ' . $e->getMessage());
//             return response()->json(['message' => 'An error occurred','error' => $e->getMessage()], 500);
//         }
//     }

//     public function index(Request $request)
//     {
//         try {
//             $perPage = $request->get('per_page', 10);
//             $search = $request->get('search', '');

//             $data = PaymentGateway::when($search, function ($query, $search) {
//                 return $query->where('name', 'ILIKE', "%{$search}%")
//                              ->orWhere('remarks', 'ILIKE', "%{$search}%")
//                              ->orWhere('code', 'ILIKE', "%{$search}%");
//             })->paginate($perPage);

//             return PaymentGatewayResponseHandler::sendFetchedResponse($data);
//         } catch (\Exception $e) {
//             return PaymentGatewayResponseHandler::sendErrorResponse('An error occurred');
//         }
//     }

//     public function show($id)
//     {
//         try {
//             $paymentGateway = PaymentGateway::find($id);
//             if (!$paymentGateway) {
//                 return PaymentGatewayResponseHandler::sendErrorResponse('PaymentGateway not found');
//             }
//             return PaymentGatewayResponseHandler::sendFetchedResponse($paymentGateway);
//         } catch (\Exception $e) {
//             return PaymentGatewayResponseHandler::sendErrorResponse('An error occurred');
//         }
//     }

//     public function update(PaymentGatewayRequest $request, $id)
//     {
//         try {
//             $paymentGateway = PaymentGateway::find($id);
//             if (!$paymentGateway) {
//                 return PaymentGatewayResponseHandler::sendErrorResponse('PaymentGateway not found');
//             }
//                         $paymentGateway->user_id = $request->user_id ?? $paymentGateway->user_id;
//             $paymentGateway->gateway_name = $request->gateway_name ?? $paymentGateway->gateway_name;
//             $paymentGateway->label = $request->label ?? $paymentGateway->label;
//             $paymentGateway->credentials = $request->credentials ?? $paymentGateway->credentials;
//             $paymentGateway->is_active = $request->is_active ?? $paymentGateway->is_active;
//             $paymentGateway->is_default = $request->is_default ?? $paymentGateway->is_default;
//             $paymentGateway->mode = $request->mode ?? $paymentGateway->mode;
//             $paymentGateway->save();
//             return PaymentGatewayResponseHandler::sendUpdatedResponse($paymentGateway);
//         } catch (\Exception $e) {
//             return PaymentGatewayResponseHandler::sendErrorResponse('An error occurred');
//         }
//     }

//     public function destroy($id)
//     {
//         try {
//             $paymentGateway = PaymentGateway::find($id);
//             if (!$paymentGateway) {
//                 return PaymentGatewayResponseHandler::sendErrorResponse('PaymentGateway not found');
//             }
//             $paymentGateway->delete();
//             return PaymentGatewayResponseHandler::sendDeletedResponse($paymentGateway);
//         } catch (\Exception $e) {
//             return PaymentGatewayResponseHandler::sendErrorResponse('An error occurred');
//         }
//     }
// }