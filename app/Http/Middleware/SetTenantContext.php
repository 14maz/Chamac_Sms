<?php

namespace App\Http\Middleware;

use App\Services\Tenant\TenantContextService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetTenantContext
{
    public function __construct(private readonly TenantContextService $tenantContextService)
    {
    }

    public function handle(Request $request, Closure $next): Response
    {
        $this->tenantContextService->setFromUser($request->user());

        return $next($request);
    }
}