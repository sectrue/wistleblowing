<?php

namespace App\Policies;

use App\Enums\SystemRole;
use App\Models\ReportAttachment;
use App\Models\User;
use App\Support\TenantContext;

class ReportAttachmentPolicy
{
    public function view(User $user, ReportAttachment $attachment): bool
    {
        return $this->canAccessBackoffice($user) && $this->inTenantContext($attachment->tenant_id);
    }

    public function download(User $user, ReportAttachment $attachment): bool
    {
        return $this->canAccessBackoffice($user) && $this->inTenantContext($attachment->tenant_id);
    }

    private function canAccessBackoffice(User $user): bool
    {
        return $user->hasAnyRole([
            SystemRole::TenantAdmin->value,
            SystemRole::CaseManager->value,
            SystemRole::Auditor->value,
        ]);
    }

    private function inTenantContext(int $tenantId): bool
    {
        return TenantContext::id() !== null && TenantContext::id() === $tenantId;
    }
}
