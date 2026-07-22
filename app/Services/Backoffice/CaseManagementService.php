<?php

namespace App\Services\Backoffice;

use App\Enums\AuditAction;
use App\Enums\ReportEventType;
use App\Enums\ReportMessageDirection;
use App\Enums\ReportStatus;
use App\Models\AuditLog;
use App\Models\Report;
use App\Models\ReportEvent;
use App\Models\ReportMessage;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CaseManagementService
{
    public function markViewed(Tenant $tenant, Report $report, User $user, Request $request): void
    {
        $report->forceFill(['last_manager_access_at' => now()])->save();

        ReportEvent::query()->create([
            'tenant_id' => $tenant->id,
            'report_id' => $report->id,
            'user_id' => $user->id,
            'event_type' => ReportEventType::ViewedByManager,
            'metadata' => ['source' => 'backoffice'],
        ]);

        $this->audit($tenant, $user, $report, AuditAction::ReportViewed, $request);
    }

    public function changeStatus(Tenant $tenant, Report $report, User $user, ReportStatus $status, ?string $reason, Request $request): Report
    {
        return DB::transaction(function () use ($tenant, $report, $user, $status, $reason, $request): Report {
            $fromStatus = $report->status;

            $report->forceFill(['status' => $status])->save();

            ReportEvent::query()->create([
                'tenant_id' => $tenant->id,
                'report_id' => $report->id,
                'user_id' => $user->id,
                'event_type' => ReportEventType::StatusChanged,
                'from_status' => $fromStatus,
                'to_status' => $status,
                'metadata' => ['reason' => $reason],
            ]);

            $this->audit($tenant, $user, $report, AuditAction::ReportStatusChanged, $request, [
                'from_status' => $fromStatus->value,
                'to_status' => $status->value,
                'reason' => $reason,
            ]);

            return $report->fresh();
        });
    }

    public function addManagerMessage(Tenant $tenant, Report $report, User $user, string $body, Request $request): ReportMessage
    {
        return $this->addMessage($tenant, $report, $user, ReportMessageDirection::ManagerToReporter, $body, $request);
    }

    public function addInternalNote(Tenant $tenant, Report $report, User $user, string $body, Request $request): ReportMessage
    {
        return $this->addMessage($tenant, $report, $user, ReportMessageDirection::InternalNote, $body, $request);
    }

    private function addMessage(Tenant $tenant, Report $report, User $user, ReportMessageDirection $direction, string $body, Request $request): ReportMessage
    {
        return DB::transaction(function () use ($tenant, $report, $user, $direction, $body, $request): ReportMessage {
            $message = ReportMessage::query()->create([
                'tenant_id' => $tenant->id,
                'report_id' => $report->id,
                'user_id' => $user->id,
                'direction' => $direction,
                'body' => $body,
            ]);

            ReportEvent::query()->create([
                'tenant_id' => $tenant->id,
                'report_id' => $report->id,
                'user_id' => $user->id,
                'event_type' => ReportEventType::MessageAdded,
                'metadata' => ['source' => 'backoffice', 'direction' => $direction->value],
            ]);

            $this->audit($tenant, $user, $message, AuditAction::MessageCreated, $request, [
                'report_id' => $report->id,
                'direction' => $direction->value,
            ]);

            return $message;
        });
    }

    private function audit(Tenant $tenant, User $user, object $auditable, AuditAction $action, Request $request, array $metadata = []): void
    {
        AuditLog::query()->create([
            'tenant_id' => $tenant->id,
            'user_id' => $user->id,
            'auditable_type' => $auditable::class,
            'auditable_id' => $auditable->id,
            'action' => $action,
            'ip_address' => $request->ip(),
            'user_agent' => (string) $request->userAgent(),
            'metadata' => $metadata,
        ]);
    }
}

