<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Wallet\TopUpWalletRequest;
use App\Services\Wallet\WalletService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class WalletController extends Controller
{
    public function __construct(private readonly WalletService $walletService)
    {
    }

    public function show(Request $request): JsonResponse
    {
        return response()->json($this->walletService->show($request->user()));
    }

    public function transactions(Request $request): JsonResponse
    {
        return response()->json($this->walletService->transactions($request->user()));
    }

    public function topUp(TopUpWalletRequest $request): JsonResponse
    {
        return response()->json($this->walletService->topUp($request->user(), $request->validated()), 201);
    }
}
