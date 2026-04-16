<?php

namespace App\Services\Tenant;

use App\Models\User;

class TenantContextService
{
    protected ?int $businessId = null;

    public function setFromUser(?User $user): void
    {
        $this->businessId = $user?->business_id;
    }

    public function businessId(): ?int
    {
        return $this->businessId;
    }

    public function hasTenantContextForUser(?User $user): bool
    {
        return (bool) $user?->business_id;
    }
}