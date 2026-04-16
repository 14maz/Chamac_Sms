<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Campaign extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'user_id',
        'name',
        'message',
        'sender_id',
        'status',
        'scheduled_at',
        'started_at',
        'completed_at',
        'total_recipients',
        'queued_recipients',
        'sent_recipients',
        'failed_recipients',
        'gateway_response',
    ];

    protected $casts = [
        'scheduled_at' => 'datetime',
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
        'total_recipients' => 'integer',
        'queued_recipients' => 'integer',
        'sent_recipients' => 'integer',
        'failed_recipients' => 'integer',
        'gateway_response' => 'array',
    ];

    public function recipients(): HasMany
    {
        return $this->hasMany(CampaignRecipient::class);
    }
}