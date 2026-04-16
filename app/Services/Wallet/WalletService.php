<?php

namespace App\Services\Wallet;

use App\Models\User;
use App\Models\Wallet;
use App\Models\WalletTransaction;

class WalletService
{
    public function show(?User $user): array
    {
        $wallet = Wallet::query()
            ->where('business_id', $user?->business_id)
            ->first();

        return [
            'data' => $wallet,
        ];
    }

    public function transactions(?User $user): array
    {
        $wallet = Wallet::query()
            ->where('business_id', $user?->business_id)
            ->first();

        if (! $wallet) {
            return [
                'data' => [],
            ];
        }

        return [
            'data' => WalletTransaction::query()
                ->where('wallet_id', $wallet->id)
                ->latest()
                ->get(),
        ];
    }

    public function topUp(?User $user, array $data): array
    {
        $wallet = Wallet::query()->firstOrCreate(
            ['business_id' => $user?->business_id],
            ['balance' => 0]
        );

        $amount = (float) ($data['amount'] ?? 0);
        $wallet->balance = $wallet->balance + $amount;
        $wallet->save();

        return [
            'message' => 'Wallet top up initiated.',
            'data' => $wallet->fresh(),
        ];
    }
}
