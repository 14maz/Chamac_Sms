<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Contacts\StoreContactRequest;
use App\Services\Contacts\ContactService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function __construct(private readonly ContactService $contactService)
    {
    }

    public function index(Request $request): JsonResponse
    {
        return response()->json($this->contactService->index($request->user()));
    }

    public function store(StoreContactRequest $request): JsonResponse
    {
        return response()->json($this->contactService->store($request->user(), $request->validated()), 201);
    }
}
