<?php

namespace App\Http\Middleware;

use App\Services\Tenant\TenantContextService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureTenantAccess
{
    public function __construct(private readonly TenantContextService $tenantContextService)
    {
    }

    public function handle(Request $request, Closure $next): Response
    {
        if (! $this->tenantContextService->hasTenantContextForUser($request->user())) {
            abort(403, 'Tenant context is required.');
        }

        return $next($request);
    }
}