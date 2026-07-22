<?php

namespace App\Http\Controllers\Backoffice;

use App\Enums\ReportStatus;
use App\Http\Controllers\Controller;
use App\Models\Report;
use App\Models\Tenant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request, Tenant $tenant): View
    {
        Gate::authorize('viewAny', Report::class);

        $counts = [];
        foreach (ReportStatus::cases() as $status) {
            $counts[$status->value] = Report::query()
                ->forTenant($tenant)
                ->where('status', $status)
                ->count();
        }

        $recentReports = Report::query()
            ->forTenant($tenant)
            ->with('category')
            ->latest('reported_at')
            ->limit(8)
            ->get();

        return view('backoffice.dashboard', [
            'tenant' => $tenant,
            'counts' => $counts,
            'recentReports' => $recentReports,
        ]);
    }
}

