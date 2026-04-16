<?php

namespace App\Actions;

use App\Models\Business;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class RegisterBusinessAction
{
    public function execute(array $data): array
    {
        return DB::transaction(function () use ($data): array {
            $business = Business::query()->create([
                'name' => $data['business_name'],
                'slug' => Str::slug($data['business_name']) . '-' . Str::random(6),
                'status' => 'active',
            ]);

            $owner = User::query()->create([
                'business_id' => $business->id,
                'name' => $data['owner_name'],
                'email' => $data['email'],
                'phone' => $data['phone'] ?? null,
                'password' => Hash::make($data['password']),
                'role' => 'owner',
            ]);

            $owner->loadMissing(['business']);
            $token = $owner->createToken('api-token')->plainTextToken;

            return [
                'message' => 'Business registered successfully.',
                'data' => [
                    'token' => $token,
                    'user' => $owner,
                    'business' => $business,
                    'business_id' => $owner->business_id,
                    'role' => $owner->role,
                ],
            ];
        });
    }
}