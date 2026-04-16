<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Campaign;
use App\Services\Campaigns\CampaignService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CampaignController extends Controller
{
    public function __construct(private readonly CampaignService $campaignService)
    {
    }

    public function index(Request $request): JsonResponse
    {
        return response()->json($this->campaignService->index($request->user()));
    }

    public function store(Request $request): JsonResponse
    {
        return response()->json($this->campaignService->store($request->user(), $request->all()), 201);
    }

    public function show(Request $request, Campaign $campaign): JsonResponse
    {
        return response()->json($this->campaignService->show($request->user(), $campaign));
    }

    public function recipients(Request $request, Campaign $campaign): JsonResponse
    {
        return response()->json($this->campaignService->recipients($request->user(), $campaign));
    }
}