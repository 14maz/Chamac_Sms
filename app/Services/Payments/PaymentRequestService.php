<?php

namespace App\Services\Payments;

use App\Models\PaymentRequest;
use App\Models\User;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PaymentRequestService
{
    public function index(?User $user): array
    {
        $businessId = $user?->business_id;

        $paymentRequests = PaymentRequest::query()
            ->when($businessId, fn ($query) => $query->where('business_id', $businessId))
            ->latest()
            ->get();

        return [
            'data' => $paymentRequests,
        ];
    }

    public function store(?User $user, array $data): array
    {
        if (! $user?->business_id) {
            abort(403, 'Tenant context is required.');
        }

        $paymentRequest = PaymentRequest::create([
            'business_id' => $user->business_id,
            'reference' => Arr::get($data, 'reference'),
            'amount' => Arr::get($data, 'amount'),
            'status' => Arr::get($data, 'status', 'pending'),
            'phone' => Arr::get($data, 'phone'),
            'metadata' => Arr::get($data, 'metadata', []),
        ]);

        return [
            'message' => 'Payment request created successfully.',
            'data' => $paymentRequest,
        ];
    }

    public function adminIndex(): array
    {
        return [
            'data' => PaymentRequest::query()->latest()->get(),
        ];
    }

    public function approve(PaymentRequest $paymentRequest, array $data = []): array
    {
        return $this->updateStatus($paymentRequest, 'approved', $data);
    }

    public function reject(PaymentRequest $paymentRequest, array $data = []): array
    {
        return $this->updateStatus($paymentRequest, 'rejected', $data);
    }

    private function updateStatus(PaymentRequest $paymentRequest, string $status, array $data = []): array
    {
        $paymentRequest->forceFill([
            'status' => $status,
            'metadata' => array_merge($paymentRequest->metadata ?? [], Arr::get($data, 'metadata', [])),
        ])->save();

        return [
            'message' => "Payment request {$status} successfully.",
            'data' => $paymentRequest->fresh(),
        ];
    }
}