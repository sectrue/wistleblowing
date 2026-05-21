<?php

namespace App\Services\Portal;

use App\Enums\ReportAttachmentVisibility;
use App\Enums\ReporterType;
use App\Enums\ReportEventType;
use App\Enums\ReportMessageDirection;
use App\Enums\ReportStatus;
use App\Models\Report;
use App\Models\ReportAttachment;
use App\Models\ReportCategory;
use App\Models\ReportEvent;
use App\Models\ReportMessage;
use App\Models\Tenant;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class ReporterPortalService
{
    public function createReport(Tenant $tenant, array $payload, array $attachments = []): array
    {
        $secret = Str::random(40);

        $report = DB::transaction(function () use ($tenant, $payload, $attachments, $secret): Report {
            $categoryId = $this->resolveCategoryId($tenant, $payload['category_slug'] ?? null);

            $report = Report::query()->create([
                'tenant_id' => $tenant->id,
                'report_category_id' => $categoryId,
                'public_code' => $this->generateUniquePublicCode(),
                'access_secret_hash' => Hash::make($secret),
                'status' => ReportStatus::Received,
                'reporter_type' => $payload['reporter_type'],
                'reported_at' => now(),
                'subject' => $payload['subject'] ?? null,
                'description' => $payload['description'],
                'reporter_sensitive_data' => $payload['reporter_type'] === ReporterType::Identified->value ? ($payload['reporter'] ?? null) : null,
                'involved_sensitive_data' => $payload['involved'] ?? null,
            ]);

            foreach ($attachments as $attachment) {
                $this->storeReporterAttachment($tenant, $report, $attachment);
            }

            ReportEvent::query()->create([
                'tenant_id' => $tenant->id,
                'report_id' => $report->id,
                'event_type' => ReportEventType::Created,
                'metadata' => ['source' => 'public_portal'],
            ]);

            return $report;
        });

        return [$report, $secret];
    }

    public function resolveAccessibleReport(Tenant $tenant, string $publicCode, string $secret): ?Report
    {
        $report = Report::query()
            ->forTenant($tenant)
            ->where('public_code', $publicCode)
            ->first();

        if (! $report || ! $report->canBeAccessedByReporter($secret)) {
            return null;
        }

        $report->markReporterAccessed();

        ReportEvent::query()->create([
            'tenant_id' => $tenant->id,
            'report_id' => $report->id,
            'event_type' => ReportEventType::ViewedByReporter,
            'metadata' => ['source' => 'public_portal'],
        ]);

        return $report->fresh(['messages' => function ($query) {
            $query->orderBy('created_at');
        }]);
    }

    public function addReporterMessage(Tenant $tenant, Report $report, string $body): ReportMessage
    {
        $message = ReportMessage::query()->create([
            'tenant_id' => $tenant->id,
            'report_id' => $report->id,
            'user_id' => null,
            'direction' => ReportMessageDirection::ReporterToManager,
            'body' => $body,
        ]);

        ReportEvent::query()->create([
            'tenant_id' => $tenant->id,
            'report_id' => $report->id,
            'event_type' => ReportEventType::MessageAdded,
            'metadata' => ['source' => 'public_portal', 'direction' => ReportMessageDirection::ReporterToManager->value],
        ]);

        return $message;
    }

    private function generateUniquePublicCode(): string
    {
        do {
            $code = Report::generatePublicCode();
        } while (Report::query()->where('public_code', $code)->exists());

        return $code;
    }

    private function resolveCategoryId(Tenant $tenant, ?string $slug): ?int
    {
        if (! $slug) {
            return null;
        }

        return ReportCategory::query()
            ->where(function ($query) use ($tenant): void {
                $query->where('tenant_id', $tenant->id)->orWhereNull('tenant_id');
            })
            ->where('slug', $slug)
            ->where('is_active', true)
            ->value('id');
    }

    private function storeReporterAttachment(Tenant $tenant, Report $report, UploadedFile $file): ReportAttachment
    {
        $storedPath = $file->store(
            'tenants/'.$tenant->id.'/reports/'.$report->public_code,
            ['disk' => 'local']
        );

        return ReportAttachment::query()->create([
            'tenant_id' => $tenant->id,
            'report_id' => $report->id,
            'uploaded_by_user_id' => null,
            'uploaded_by_reporter' => true,
            'visibility' => ReportAttachmentVisibility::Managers,
            'disk' => 'local',
            'path' => $storedPath,
            'original_name' => $file->getClientOriginalName(),
            'mime_type' => $file->getClientMimeType(),
            'size' => $file->getSize() ?: 0,
            'checksum' => hash_file('sha256', $file->getRealPath()),
        ]);
    }
}
