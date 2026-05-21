<?php

namespace App\Http\Middleware;

use App\Models\Tenant;
use App\Support\TenantContext;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ResolveTenantContext
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user) {
            abort(401);
        }

        if (method_exists($user, 'hasRole') && $user->hasRole('super_admin')) {
            TenantContext::clear();

            return $next($request);
        }

        $tenantSlug = (string) $request->header('X-Tenant-Slug', '');

        if ($tenantSlug === '') {
            abort(400, 'Missing tenant context.');
        }

        $tenant = Tenant::query()
            ->where('slug', $tenantSlug)
            ->where('is_active', true)
            ->first();

        if (! $tenant) {
            abort(404, 'Tenant not found.');
        }

        if (! method_exists($user, 'belongsToTenant') || ! $user->belongsToTenant($tenant->id)) {
            abort(403, 'User is not allowed in this tenant.');
        }

        $request->attributes->set('tenant', $tenant);
        TenantContext::set($tenant->id);

        return $next($request);
    }
}
