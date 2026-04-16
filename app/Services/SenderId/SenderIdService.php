<?php

namespace App\Services\SenderId;

use App\Models\SenderId;
use App\Models\User;

class SenderIdService
{
    public function index(?User $user): array
    {
        return [
            'data' => SenderId::query()->latest()->get(),
        ];
    }

    public function store(?User $user, array $data): array
    {
        $senderId = SenderId::query()->create(array_merge($data, [
            'business_id' => $user?->business_id,
        ]));

        return [
            'message' => 'Sender ID created successfully.',
            'data' => $senderId,
        ];
    }
}
