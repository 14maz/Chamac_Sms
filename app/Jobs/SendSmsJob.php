<?php

namespace App\Jobs;

use App\Models\CampaignRecipient;
use App\Services\AfricaTalking\AfricaTalkingClient;
use App\Services\Sms\WalletBillingService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class SendSmsJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    public int $tries = 5;

    public function __construct(public int $recipientId)
    {
    }

    public function handle(AfricaTalkingClient $client, WalletBillingService $billingService): void
    {
        $recipient = CampaignRecipient::query()->with('campaign')->findOrFail($this->recipientId);

        if ($recipient->status === 'sent' || $recipient->status === 'delivered') {
            return;
        }

        if ($recipient->campaign->status === 'failed') {
            return;
        }

        try {
            $response = $client->sendSms($recipient->phone, $recipient->campaign->message, $recipient->campaign->sender_id, $recipient->idempotency_key);
            $recipient->forceFill([
                'status' => 'sent',
                'sent_at' => now(),
                'provider_message_id' => data_get($response, 'SMSMessageData.Recipients.0.messageId'),
                'provider_status' => data_get($response, 'SMSMessageData.Recipients.0.status'),
            ])->save();
        } catch (\Throwable $e) {
            $recipient->forceFill([
                'status' => 'failed',
                'failed_at' => now(),
                'error_message' => $e->getMessage(),
            ])->save();

            Log::error('SMS send failed', ['recipient_id' => $recipient->id, 'error' => $e->getMessage()]);

            throw $e instanceof RuntimeException ? $e : new RuntimeException($e->getMessage(), 0, $e);
        }
    }
}