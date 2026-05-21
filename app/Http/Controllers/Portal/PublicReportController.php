<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Http\Requests\Portal\ReporterAccessRequest;
use App\Http\Requests\Portal\StorePublicReportRequest;
use App\Http\Requests\Portal\StoreReporterMessageRequest;
use App\Models\Tenant;
use App\Services\Portal\ReporterPortalService;
use Illuminate\Http\JsonResponse;

class PublicReportController extends Controller
{
    public function __construct(private readonly ReporterPortalService $service)
    {
    }

    public function store(StorePublicReportRequest $request, Tenant $tenant): JsonResponse
    {
        $settings = $tenant->settings;
        if ($settings && ! $settings->public_portal_enabled) {
            abort(403, 'Public portal is disabled for this tenant.');
        }

        [$report, $secret] = $this->service->createReport(
            $tenant,
            $request->validated(),
            $request->file('attachments', [])
        );

        return response()->json([
            'public_code' => $report->public_code,
            'secret' => $secret,
            'status' => $report->status->value,
            'reported_at' => $report->reported_at?->toIso8601String(),
        ], 201);
    }

    public function show(ReporterAccessRequest $request, Tenant $tenant): JsonResponse
    {
        $payload = $request->validated();

        $report = $this->service->resolveAccessibleReport($tenant, $payload['public_code'], $payload['secret']);

        if (! $report) {
            return response()->json(['message' => 'Invalid access code or secret.'], 403);
        }

        return response()->json([
            'report' => [
                'public_code' => $report->public_code,
                'status' => $report->status->value,
                'subject' => $report->subject,
                'description' => $report->description,
                'reported_at' => $report->reported_at?->toIso8601String(),
                'messages' => $report->messages->map(fn ($message): array => [
                    'direction' => $message->direction->value,
                    'body' => $message->body,
                    'created_at' => $message->created_at?->toIso8601String(),
                ])->values(),
            ],
        ]);
    }

    public function storeMessage(StoreReporterMessageRequest $request, Tenant $tenant): JsonResponse
    {
        $payload = $request->validated();

        $report = $this->service->resolveAccessibleReport($tenant, $payload['public_code'], $payload['secret']);

        if (! $report) {
            return response()->json(['message' => 'Invalid access code or secret.'], 403);
        }

        $message = $this->service->addReporterMessage($tenant, $report, $payload['body']);

        return response()->json([
            'message' => [
                'direction' => $message->direction->value,
                'body' => $message->body,
                'created_at' => $message->created_at?->toIso8601String(),
            ],
        ], 201);
    }
}
