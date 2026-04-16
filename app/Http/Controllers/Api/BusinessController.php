<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Business\UpdateBusinessProfileRequest;
use App\Services\Business\BusinessService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BusinessController extends Controller
{
    public function __construct(private readonly BusinessService $businessService)
    {
    }

    public function show(Request $request): JsonResponse
    {
        return response()->json($this->businessService->show($request->user()));
    }

    public function update(UpdateBusinessProfileRequest $request): JsonResponse
    {
        return response()->json($this->businessService->update($request->user(), $request->validated()));
    }

    public function adminIndex(): JsonResponse
    {
        return response()->json($this->businessService->adminIndex());
    }
}
