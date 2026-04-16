<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CampaignRecipient extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'campaign_id',
        'phone',
        'status',
        'queued_at',
        'sent_at',
        'delivered_at',
        'failed_at',
        'provider_message_id',
        'provider_status',
        'error_code',
        'error_message',
        'attempts',
        'idempotency_key',
        'payload',
    ];

    protected $casts = [
        'queued_at' => 'datetime',
        'sent_at' => 'datetime',
        'delivered_at' => 'datetime',
        'failed_at' => 'datetime',
        'attempts' => 'integer',
        'payload' => 'array',
    ];

    public function campaign(): BelongsTo
    {
        return $this->belongsTo(Campaign::class);
    }
}