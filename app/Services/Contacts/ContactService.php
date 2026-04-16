<?php

namespace App\Services\Contacts;

use App\Models\Contact;
use App\Models\User;

class ContactService
{
    public function index(?User $user): array
    {
        return [
            'data' => Contact::query()->latest()->get(),
        ];
    }

    public function store(?User $user, array $data): array
    {
        $contact = Contact::query()->create(array_merge($data, [
            'business_id' => $user?->business_id,
        ]));

        return [
            'message' => 'Contact created successfully.',
            'data' => $contact,
        ];
    }
}
