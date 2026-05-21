<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Http\Requests\Portal\ReporterAccessRequest;
use App\Http\Requests\Portal\StorePublicReportRequest;
use App\Models\Report;
use App\Models\ReportCategory;
use App\Models\Tenant;
use App\Services\Portal\ReporterPortalService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PortalUiController extends Controller
{
    public function __construct(private readonly ReporterPortalService $service)
    {
    }

    public function create(Tenant $tenant): View
    {
        $this->ensurePortalEnabled($tenant);

        $categories = ReportCategory::query()
            ->where(function ($query) use ($tenant): void {
                $query->where('tenant_id', $tenant->id)->orWhereNull('tenant_id');
            })
            ->where('is_active', true)
            ->orderBy('name')
            ->get(['name', 'slug']);

        return view('portal.create', [
            'tenant' => $tenant,
            'categories' => $categories,
        ]);
    }

    public function store(StorePublicReportRequest $request, Tenant $tenant): RedirectResponse
    {
        $this->ensurePortalEnabled($tenant);

        [$report, $secret] = $this->service->createReport(
            $tenant,
            $request->validated(),
            $request->file('attachments', [])
        );

        session()->put($this->confirmationKey($tenant, $report->public_code), $secret);

        return redirect()->route('portal.ui.confirmation', [
            'tenant' => $tenant->slug,
            'publicCode' => $report->public_code,
        ]);
    }

    public function confirmation(Tenant $tenant, string $publicCode): View
    {
        $report = Report::query()
            ->forTenant($tenant)
            ->where('public_code', $publicCode)
            ->firstOrFail();

        $secret = session()->pull($this->confirmationKey($tenant, $report->public_code));

        return view('portal.confirmation', [
            'tenant' => $tenant,
            'report' => $report,
            'secret' => $secret,
        ]);
    }

    public function accessForm(Tenant $tenant): View
    {
        $this->ensurePortalEnabled($tenant);

        return view('portal.access', ['tenant' => $tenant]);
    }

    public function access(ReporterAccessRequest $request, Tenant $tenant): RedirectResponse
    {
        $this->ensurePortalEnabled($tenant);

        $payload = $request->validated();
        $report = $this->service->resolveAccessibleReport($tenant, $payload['public_code'], $payload['secret']);

        if (! $report) {
            return back()
                ->withInput($request->except('secret'))
                ->withErrors(['access' => 'Codice pratica o secret non validi.']);
        }

        session()->put($this->accessKey($tenant, $report->public_code), $payload['secret']);

        return redirect()->route('portal.ui.case', [
            'tenant' => $tenant->slug,
            'publicCode' => $report->public_code,
        ]);
    }

    public function showCase(Tenant $tenant, string $publicCode): RedirectResponse|View
    {
        $this->ensurePortalEnabled($tenant);

        $secret = (string) session()->get($this->accessKey($tenant, $publicCode), '');
        if ($secret === '') {
            return redirect()
                ->route('portal.ui.access.form', ['tenant' => $tenant->slug])
                ->withErrors(['access' => 'Inserisci di nuovo codice pratica e secret.']);
        }

        $report = $this->service->resolveAccessibleReport($tenant, $publicCode, $secret);
        if (! $report) {
            session()->forget($this->accessKey($tenant, $publicCode));

            return redirect()
                ->route('portal.ui.access.form', ['tenant' => $tenant->slug])
                ->withErrors(['access' => 'Sessione pratica non valida.']);
        }

        return view('portal.case', [
            'tenant' => $tenant,
            'report' => $report,
        ]);
    }

    public function storeMessage(Request $request, Tenant $tenant, string $publicCode): RedirectResponse
    {
        $this->ensurePortalEnabled($tenant);

        $validated = $request->validate([
            'body' => ['required', 'string', 'min:2', 'max:10000'],
        ]);

        $secret = (string) session()->get($this->accessKey($tenant, $publicCode), '');
        if ($secret === '') {
            return redirect()
                ->route('portal.ui.access.form', ['tenant' => $tenant->slug])
                ->withErrors(['access' => 'Accesso scaduto. Inserisci nuovamente i dati pratica.']);
        }

        $report = $this->service->resolveAccessibleReport($tenant, $publicCode, $secret);
        if (! $report) {
            session()->forget($this->accessKey($tenant, $publicCode));

            return redirect()
                ->route('portal.ui.access.form', ['tenant' => $tenant->slug])
                ->withErrors(['access' => 'Accesso pratica non valido.']);
        }

        $this->service->addReporterMessage($tenant, $report, $validated['body']);

        return redirect()->route('portal.ui.case', [
            'tenant' => $tenant->slug,
            'publicCode' => $publicCode,
        ])->with('status', 'Messaggio inviato.');
    }

    private function ensurePortalEnabled(Tenant $tenant): void
    {
        $settings = $tenant->settings;
        if ($settings && ! $settings->public_portal_enabled) {
            abort(403, 'Public portal is disabled for this tenant.');
        }
    }

    private function confirmationKey(Tenant $tenant, string $publicCode): string
    {
        return 'portal.confirmation.'.$tenant->id.'.'.$publicCode;
    }

    private function accessKey(Tenant $tenant, string $publicCode): string
    {
        return 'portal.access.'.$tenant->id.'.'.$publicCode;
    }
}

