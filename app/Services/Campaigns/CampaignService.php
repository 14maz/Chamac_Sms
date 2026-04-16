<?php

namespace App\Services\Campaigns;

use App\Models\Campaign;
use App\Models\CampaignRecipient;
use App\Models\User;

class CampaignService
{
    public function index(?User $user): array
    {
        return [
            'data' => Campaign::query()
                ->where('business_id', $user?->business_id)
                ->latest()
                ->get(),
        ];
    }

    public function store(?User $user, array $data): array
    {
        $campaign = Campaign::query()->create([
            'business_id' => $user?->business_id,
            'user_id' => $user?->id,
            'name' => $data['name'] ?? null,
            'message' => $data['message'] ?? null,
            'sender_id' => $data['sender_id'] ?? null,
            'status' => $data['status'] ?? 'draft',
            'scheduled_at' => $data['scheduled_at'] ?? null,
        ]);

        return [
            'message' => 'Campaign created successfully.',
            'data' => $campaign,
        ];
    }

    public function show(?User $user, Campaign $campaign): array
    {
        abort_unless($campaign->business_id === $user?->business_id, 403);

        return [
            'data' => $campaign,
        ];
    }

    public function recipients(?User $user, Campaign $campaign): array
    {
        abort_unless($campaign->business_id === $user?->business_id, 403);

        return [
            'data' => CampaignRecipient::query()
                ->where('campaign_id', $campaign->id)
                ->latest()
                ->get(),
        ];
    }
}