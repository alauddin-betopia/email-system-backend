<?php

namespace App\Http\Controllers\api\v1;

use App\Http\Controllers\Controller;
use  App\Http\Requests\PaymentGatewayRequest;
// use App\app\Http\Requests\UpdatePaymentGatewayRequest;
// use App\app\Http\Responses\PaymentGatewayResource;
use  App\Http\Services\PaymentGatewayService;
use  Illuminate\Http\Request;

class PaymentGatewayController extends Controller
{
    protected $PaymentGatewayService;

    public function __construct(PaymentGatewayService $PaymentGatewayService) { 
            $this->PaymentGatewayService = $PaymentGatewayService; 
    }

    public function index(Request $request) { 
            return $this->PaymentGatewayService->index($request); 
    }
    public function store(PaymentGatewayRequest $r) { 
            return $this->PaymentGatewayService->create($r); 
    }

    public function show($id) { 
            return $this->PaymentGatewayService->show($id); 
    }
    public function update(PaymentGatewayRequest $r, $id) { 
            return $this->PaymentGatewayService->update($r, $id); 
    }
    public function destroy($id) { 
            return $this->PaymentGatewayService->destroy($id);            
    }
}