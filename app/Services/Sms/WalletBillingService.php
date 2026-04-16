<?php

namespace App\Services\Sms;

use App\Models\Campaign;
use App\Models\Wallet;
use App\Models\WalletTransaction;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class WalletBillingService
{
    public function reserveForCampaign(Campaign $campaign, int $recipientsCount, string $currency = 'USD'): WalletTransaction
    {
        $wallet = Wallet::query()->where('user_id', $campaign->user_id)->lockForUpdate()->first();

        if (! $wallet) {
            throw new RuntimeException('Wallet not found for campaign owner.');
        }

        $costPerSms = 1.00;
        $totalCost = round($recipientsCount * $costPerSms, 2);

        if ((float) $wallet->balance < $totalCost) {
            throw new RuntimeException('Insufficient wallet balance.');
        }

        return DB::transaction(function () use ($wallet, $campaign, $totalCost, $currency) {
            $wallet->balance = (float) $wallet->balance - $totalCost;
            $wallet->reserved_balance = (float) $wallet->reserved_balance + $totalCost;
            $wallet->save();

            return WalletTransaction::create([
                'wallet_id' => $wallet->id,
                'campaign_id' => $campaign->id,
                'type' => 'reserve',
                'status' => 'completed',
                'amount' => $totalCost,
                'currency' => $currency,
                'reference' => 'camp_'.$campaign->id.'_'.now()->timestamp,
                'idempotency_key' => 'campaign_'.$campaign->id.'_reserve',
                'meta' => ['recipients' => $recipientsCount],
                'processed_at' => now(),
            ]);
        });
    }
}