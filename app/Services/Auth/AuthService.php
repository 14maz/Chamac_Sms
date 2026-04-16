<?php

namespace App\Services\Auth;

use App\Actions\RegisterBusinessAction;
use App\Models\User;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Support\Facades\Hash;

class AuthService
{
    public function __construct(
        private readonly RegisterBusinessAction $registerBusinessAction
    ) {
    }

    public function registerBusiness(array $data): array
    {
        return $this->registerBusinessAction->execute($data);
    }

    public function login(array $data): array
    {
        $user = User::query()
            ->where('email', $data['email'])
            ->whereNull('deleted_at')
            ->first();

        if (! $user || ! Hash::check($data['password'], $user->password)) {
            throw AuthenticationException::withMessages([
                'email' => ['The provided credentials are incorrect.'],
            ]);
        }

        $user->tokens()->delete();
        $user->loadMissing(['business']);

        $token = $user->createToken('api-token')->plainTextToken;

        return [
            'message' => 'Login successful.',
            'data' => [
                'token' => $token,
                'user' => $user,
                'business_id' => $user->business_id,
                'role' => $user->role,
            ],
        ];
    }

    public function logout(?User $user): array
    {
        if ($user) {
            $user->currentAccessToken()?->delete();
        }

        return [
            'message' => 'Logged out successfully.',
        ];
    }

    public function me(?User $user): array
    {
        if (! $user) {
            return [
                'data' => null,
            ];
        }

        $user->loadMissing(['business']);

        return [
            'data' => [
                'user' => $user,
                'business_id' => $user->business_id,
                'role' => $user->role,
            ],
        ];
    }
}