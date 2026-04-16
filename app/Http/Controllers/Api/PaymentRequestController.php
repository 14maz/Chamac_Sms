<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PaymentRequest;
use App\Services\Payments\PaymentRequestService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PaymentRequestController extends Controller
{
    public function __construct(private readonly PaymentRequestService $paymentRequestService)
    {
    }

    public function index(Request $request): JsonResponse
    {
        return response()->json($this->paymentRequestService->index($request->user()));
    }

    public function store(Request $request): JsonResponse
    {
        return response()->json($this->paymentRequestService->store($request->user(), $request->all()), 201);
    }

    public function adminIndex(): JsonResponse
    {
        return response()->json($this->paymentRequestService->adminIndex());
    }

    public function approve(Request $request, PaymentRequest $paymentRequest): JsonResponse
    {
        return response()->json($this->paymentRequestService->approve($paymentRequest, $request->all()));
    }

    public function reject(Request $request, PaymentRequest $paymentRequest): JsonResponse
    {
        return response()->json($this->paymentRequestService->reject($paymentRequest, $request->all()));
    }
}