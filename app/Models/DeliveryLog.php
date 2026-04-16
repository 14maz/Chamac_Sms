<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DeliveryLog extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'campaign_recipient_id',
        'provider_message_id',
        'phone',
        'status',
        'status_details',
        'raw_payload',
        'received_at',
        'idempotency_key',
    ];

    protected $casts = [
        'status_details' => 'array',
        'raw_payload' => 'array',
        'received_at' => 'datetime',
    ];

    public function recipient(): BelongsTo
    {
        return $this->belongsTo(CampaignRecipient::class, 'campaign_recipient_id');
    }
}