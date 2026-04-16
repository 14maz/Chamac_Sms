<?php

namespace App\Http\Controllers;

use App\Jobs\ProcessDeliveryCallbackJob;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SmsWebhookController extends Controller
{
    public function delivery(Request $request): JsonResponse
    {
        ProcessDeliveryCallbackJob::dispatch($request->all())->onQueue('webhooks');

        return response()->json(['ok' => true]);
    }
}