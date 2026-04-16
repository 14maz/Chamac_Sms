<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ContactGroups\StoreContactGroupRequest;
use App\Services\Contacts\ContactGroupService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ContactGroupController extends Controller
{
    public function __construct(private readonly ContactGroupService $contactGroupService)
    {
    }

    public function index(Request $request): JsonResponse
    {
        return response()->json($this->contactGroupService->index($request->user()));
    }

    public function store(StoreContactGroupRequest $request): JsonResponse
    {
        return response()->json($this->contactGroupService->store($request->user(), $request->validated()), 201);
    }
}
