<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\SenderIds\StoreSenderIdRequest;
use App\Services\SenderId\SenderIdService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SenderIdController extends Controller
{
    public function __construct(private readonly SenderIdService $senderIdService)
    {
    }

    public function index(Request $request): JsonResponse
    {
        return response()->json($this->senderIdService->index($request->user()));
    }

    public function store(StoreSenderIdRequest $request): JsonResponse
    {
        return response()->json($this->senderIdService->store($request->user(), $request->validated()), 201);
    }
}
