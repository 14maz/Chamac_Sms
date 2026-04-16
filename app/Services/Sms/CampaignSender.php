<?php

namespace App\Services\Sms;

use App\Jobs\DispatchCampaignRecipientJob;
use App\Models\Campaign;
use App\Models\CampaignRecipient;
use Illuminate\Support\Facades\DB;

class CampaignSender
{
    public function queueCampaign(Campaign $campaign): void
    {
        DB::transaction(function () use ($campaign) {
            $campaign->loadMissing('recipients');

            if ($campaign->status !== 'queued') {
                $campaign->status = 'queued';
                $campaign->save();
            }

            foreach ($campaign->recipients as $recipient) {
                if ($recipient->status === 'pending' || $recipient->status === 'queued') {
                    DispatchCampaignRecipientJob::dispatch($recipient->id)->onQueue('sms');
                }
            }
        });
    }

    public function markRecipientQueued(CampaignRecipient $recipient, string $idempotencyKey): CampaignRecipient
    {
        $recipient->forceFill([
            'status' => 'queued',
            'queued_at' => now(),
            'idempotency_key' => $idempotencyKey,
        ])->save();

        return $recipient;
    }
}