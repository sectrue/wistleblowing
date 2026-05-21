<?php

namespace App\Policies;

use App\Enums\SystemRole;
use App\Models\Report;
use App\Models\User;
use App\Support\TenantContext;

class ReportPolicy
{
    public function viewAny(User $user): bool
    {
        return $this->canAccessBackoffice($user);
    }

    public function view(User $user, Report $report): bool
    {
        return $this->canAccessBackoffice($user) && $this->inTenantContext($report->tenant_id);
    }

    public function update(User $user, Report $report): bool
    {
        return $this->canManageCases($user) && $this->inTenantContext($report->tenant_id);
    }

    private function canAccessBackoffice(User $user): bool
    {
        return $user->hasAnyRole([
            SystemRole::TenantAdmin->value,
            SystemRole::CaseManager->value,
            SystemRole::Auditor->value,
        ]);
    }

    private function canManageCases(User $user): bool
    {
        return $user->hasAnyRole([
            SystemRole::TenantAdmin->value,
            SystemRole::CaseManager->value,
        ]);
    }

    private function inTenantContext(int $tenantId): bool
    {
        return TenantContext::id() !== null && TenantContext::id() === $tenantId;
    }
}
