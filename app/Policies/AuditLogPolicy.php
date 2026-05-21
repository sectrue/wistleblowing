<?php

namespace App\Policies;

use App\Enums\SystemRole;
use App\Models\AuditLog;
use App\Models\User;
use App\Support\TenantContext;

class AuditLogPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole([
            SystemRole::TenantAdmin->value,
            SystemRole::Auditor->value,
        ]);
    }

    public function view(User $user, AuditLog $auditLog): bool
    {
        if (! $this->viewAny($user)) {
            return false;
        }

        if ($auditLog->tenant_id === null) {
            return $user->hasRole(SystemRole::SuperAdmin->value);
        }

        return TenantContext::id() !== null && TenantContext::id() === $auditLog->tenant_id;
    }
}
