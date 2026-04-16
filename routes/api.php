<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BusinessController;
use App\Http\Controllers\Api\CampaignController;
use App\Http\Controllers\Api\ContactController;
use App\Http\Controllers\Api\ContactGroupController;
use App\Http\Controllers\Api\PaymentRequestController;
use App\Http\Controllers\Api\SenderIdController;
use App\Http\Controllers\Api\WalletController;
use App\Http\Controllers\SmsWebhookController;
use Illuminate\Support\Facades\Route;

Route::prefix('auth')->group(function () {
    Route::post('/register-business', [AuthController::class, 'registerBusiness']);
    Route::post('/login', [AuthController::class, 'login']);
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout']);
        Route::get('/me', [AuthController::class, 'me']);
    });
});

Route::middleware(['auth:sanctum', 'tenant'])->group(function () {
    Route::get('/business/profile', [BusinessController::class, 'show']);
    Route::put('/business/profile', [BusinessController::class, 'update']);

    Route::get('/wallet', [WalletController::class, 'show']);
    Route::get('/wallet/transactions', [WalletController::class, 'transactions']);
    Route::post('/wallet/topup', [WalletController::class, 'topUp']);

    Route::get('/sender-ids', [SenderIdController::class, 'index']);
    Route::post('/sender-ids', [SenderIdController::class, 'store']);

    Route::get('/contacts', [ContactController::class, 'index']);
    Route::post('/contacts', [ContactController::class, 'store']);

    Route::get('/contact-groups', [ContactGroupController::class, 'index']);
    Route::post('/contact-groups', [ContactGroupController::class, 'store']);

    Route::get('/campaigns', [CampaignController::class, 'index']);
    Route::post('/campaigns', [CampaignController::class, 'store']);
    Route::get('/campaigns/{campaign}', [CampaignController::class, 'show']);
    Route::get('/campaigns/{campaign}/recipients', [CampaignController::class, 'recipients']);

    Route::get('/payment-requests', [PaymentRequestController::class, 'index']);
    Route::post('/payment-requests', [PaymentRequestController::class, 'store']);
});

Route::middleware(['auth:sanctum', 'role:super_admin'])->prefix('admin')->group(function () {
    Route::get('/businesses', [BusinessController::class, 'adminIndex']);
    Route::get('/payment-requests', [PaymentRequestController::class, 'adminIndex']);
    Route::patch('/payment-requests/{paymentRequest}/approve', [PaymentRequestController::class, 'approve']);
    Route::patch('/payment-requests/{paymentRequest}/reject', [PaymentRequestController::class, 'reject']);
});

Route::post('/webhooks/sms/delivery', [SmsWebhookController::class, 'delivery']);