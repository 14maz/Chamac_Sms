<?php

namespace App\Jobs;

use App\Models\CampaignRecipient;
use App\Models\DeliveryLog;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class ProcessDeliveryCallbackJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    public int $tries = 3;

    public function __construct(public array $payload)
    {
    }

    public function handle(): void
    {
        $providerMessageId = data_get($this->payload, 'messageId') ?? data_get($this->payload, 'SMSMessageData.Recipients.0.messageId');
        $phone = data_get($this->payload, 'phoneNumber') ?? data_get($this->payload, 'SMSMessageData.Recipients.0.number');
        $status = strtolower((string) (data_get($this->payload, 'status') ?? data_get($this->payload, 'SMSMessageData.Recipients.0.status') ?? 'unknown'));

        $recipient = CampaignRecipient::query()->where('provider_message_id', $providerMessageId)->orWhere('phone', $phone)->first();

        if (! $recipient) {
            DeliveryLog::create([
                'campaign_recipient_id' => null,
                'provider_message_id' => $providerMessageId,
                'phone' => $phone,
                'status' => $status,
                'status_details' => ['note' => 'recipient not found'],
                'raw_payload' => $this->payload,
                'received_at' => now(),
                'idempotency_key' => sha1(json_encode($this->payload)),
            ]);

            return;
        }

        DeliveryLog::create([
            'campaign_recipient_id' => $recipient->id,
            'provider_message_id' => $providerMessageId,
            'phone' => $phone,
            'status' => $status,
            'status_details' => $this->payload,
            'raw_payload' => $this->payload,
            'received_at' => now(),
            'idempotency_key' => sha1(json_encode($this->payload)),
        ]);

        $recipient->forceFill([
            'status' => $status === 'delivered' ? 'delivered' : $recipient->status,
            'delivered_at' => $status === 'delivered' ? now() : $recipient->delivered_at,
        ])->save();
    }
}