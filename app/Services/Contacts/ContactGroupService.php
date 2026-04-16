<?php

namespace App\Services\Contacts;

use App\Models\ContactGroup;
use App\Models\User;

class ContactGroupService
{
    public function index(?User $user): array
    {
        return [
            'data' => ContactGroup::query()->latest()->get(),
        ];
    }

    public function store(?User $user, array $data): array
    {
        $contactGroup = ContactGroup::query()->create(array_merge($data, [
            'business_id' => $user?->business_id,
        ]));

        return [
            'message' => 'Contact group created successfully.',
            'data' => $contactGroup,
        ];
    }
}
