<?php

namespace App\Http\Controllers\Backoffice;

use App\Enums\ReportMessageDirection;
use App\Enums\ReportStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Backoffice\StoreBackofficeMessageRequest;
use App\Http\Requests\Backoffice\StoreInternalNoteRequest;
use App\Http\Requests\Backoffice\UpdateReportStatusRequest;
use App\Models\Report;
use App\Models\Tenant;
use App\Services\Backoffice\CaseManagementService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function __construct(private readonly CaseManagementService $caseManagementService)
    {
    }

    public function index(Request $request, Tenant $tenant): View
    {
        Gate::authorize('viewAny', Report::class);

        $reports = Report::query()
            ->forTenant($tenant)
            ->with('category')
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->string('status')))
            ->when($request->filled('q'), function ($query) use ($request): void {
                $q = '%'.$request->string('q')->toString().'%';
                $query->where(function ($nested) use ($q): void {
                    $nested->where('public_code', 'like', $q)
                        ->orWhere('subject', 'like', $q)
                        ->orWhere('description', 'like', $q);
                });
            })
            ->latest('reported_at')
            ->paginate(15)
            ->withQueryString();

        return view('backoffice.reports.index', [
            'tenant' => $tenant,
            'reports' => $reports,
            'statuses' => ReportStatus::cases(),
        ]);
    }

    public function show(Request $request, Tenant $tenant, Report $report): View
    {
        $this->ensureTenantReport($tenant, $report);
        Gate::authorize('view', $report);

        $this->caseManagementService->markViewed($tenant, $report, $request->user(), $request);

        return view('backoffice.reports.show', [
            'tenant' => $tenant,
            'report' => $report->fresh(['category', 'messages.user', 'attachments', 'events.user']),
            'statuses' => ReportStatus::cases(),
            'internalNoteDirection' => ReportMessageDirection::InternalNote,
        ]);
    }

    public function updateStatus(UpdateReportStatusRequest $request, Tenant $tenant, Report $report): RedirectResponse
    {
        $this->ensureTenantReport($tenant, $report);
        Gate::authorize('update', $report);

        $validated = $request->validated();
        $this->caseManagementService->changeStatus(
            $tenant,
            $report,
            $request->user(),
            ReportStatus::from($validated['status']),
            $validated['reason'] ?? null,
            $request
        );

        return back()->with('status', 'Stato pratica aggiornato.');
    }

    public function storeMessage(StoreBackofficeMessageRequest $request, Tenant $tenant, Report $report): RedirectResponse
    {
        $this->ensureTenantReport($tenant, $report);
        Gate::authorize('update', $report);

        $this->caseManagementService->addManagerMessage($tenant, $report, $request->user(), $request->validated('body'), $request);

        return back()->with('status', 'Messaggio inviato al segnalante.');
    }

    public function storeInternalNote(StoreInternalNoteRequest $request, Tenant $tenant, Report $report): RedirectResponse
    {
        $this->ensureTenantReport($tenant, $report);
        Gate::authorize('update', $report);

        $this->caseManagementService->addInternalNote($tenant, $report, $request->user(), $request->validated('body'), $request);

        return back()->with('status', 'Nota interna salvata.');
    }

    private function ensureTenantReport(Tenant $tenant, Report $report): void
    {
        abort_unless($report->tenant_id === $tenant->id, 404);
    }
}

