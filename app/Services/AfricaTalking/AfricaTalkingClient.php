<?php

namespace App\Services\AfricaTalking;

use RuntimeException;
use Illuminate\Support\Facades\Http;

class AfricaTalkingClient
{
    public function __construct(
        private readonly string $username,
        private readonly string $apiKey,
        private readonly string $baseUrl = 'https://api.africastalking.com'
    ) {
    }

    public function sendSms(string $to, string $message, ?string $from = null, ?string $bulkId = null): array
    {
        $response = Http::withHeaders([
            'apiKey' => $this->apiKey,
            'Accept' => 'application/json',
        ])->asForm()->post($this->baseUrl.'/version1/messaging', array_filter([
            'username' => $this->username,
            'to' => $to,
            'message' => $message,
            'from' => $from,
            'bulkSMSMode' => 1,
            'enqueue' => 1,
            'bulkId' => $bulkId,
        ], static fn ($value) => $value !== null && $value !== ''));

        if ($response->failed()) {
            throw new RuntimeException('Africa\'s Talking SMS request failed: '.$response->body());
        }

        return $response->json() ?? [];
    }
}