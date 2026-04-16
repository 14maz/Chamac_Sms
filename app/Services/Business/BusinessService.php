<?php

namespace App\Services\Business;

use App\Models\Business;
use App\Models\User;

class BusinessService
{
    public function show(?User $user): array
    {
        $business = $user?->business;

        return [
            'data' => $business,
        ];
    }

    public function update(?User $user, array $data): array
    {
        $business = $user?->business;

        if (! $business) {
            return [
                'message' => 'Business not found.',
                'data' => null,
            ];
        }

        $business->fill(array_intersect_key($data, array_flip(['name', 'slug', 'status'])));
        $business->save();

        return [
            'message' => 'Business updated successfully.',
            'data' => $business->fresh(),
        ];
    }

    public function adminIndex(): array
    {
        return [
            'data' => Business::query()->latest()->get(),
        ];
    }
}
