<?php

namespace App\Jobs;

use App\Models\CampaignRecipient;
use App\Services\Sms\CampaignSender;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class DispatchCampaignRecipientJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    public int $tries = 5;

    public function __construct(public int $recipientId)
    {
    }

    public function handle(CampaignSender $campaignSender): void
    {
        $recipient = CampaignRecipient::query()->findOrFail($this->recipientId);

        if ($recipient->status !== 'pending') {
            return;
        }

        $campaignSender->markRecipientQueued($recipient, 'recipient_'.$recipient->id.'_'.now()->timestamp);
        SendSmsJob::dispatch($recipient->id)->onQueue('sms');
    }
}