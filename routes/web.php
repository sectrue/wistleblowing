<?php

use App\Http\Controllers\Backoffice\AuthController as BackofficeAuthController;
use App\Http\Controllers\Backoffice\DashboardController as BackofficeDashboardController;
use App\Http\Controllers\Backoffice\ReportController as BackofficeReportController;
use App\Http\Controllers\Portal\PublicReportController;
use App\Http\Controllers\Portal\PortalUiController;
use App\Models\Tenant;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $tenants = Tenant::query()
        ->where('is_active', true)
        ->orderBy('name')
        ->limit(20)
        ->get(['name', 'slug']);

    return view('portal.home', ['tenants' => $tenants]);
});

Route::get('/login', fn () => redirect()->route('backoffice.login'))->name('login');

Route::prefix('backoffice')
    ->middleware(['auth:sanctum', 'tenant.context'])
    ->group(function (): void {
        Route::get('/ping', function () {
            /** @var Tenant $tenant */
            $tenant = request()->attributes->get('tenant');

            return response()->json([
                'ok' => true,
                'tenant' => $tenant?->slug,
                'user_id' => request()->user()?->id,
            ]);
        });
    });

Route::prefix('backoffice')->name('backoffice.')->group(function (): void {
    Route::get('/login', [BackofficeAuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [BackofficeAuthController::class, 'login'])->name('login.store')->middleware('throttle:10,1');
    Route::post('/logout', [BackofficeAuthController::class, 'logout'])->name('logout')->middleware('auth');

    Route::prefix('{tenant:slug}')
        ->middleware(['auth', 'tenant.context'])
        ->group(function (): void {
            Route::get('/', BackofficeDashboardController::class)->name('dashboard');
            Route::get('/reports', [BackofficeReportController::class, 'index'])->name('reports.index');
            Route::get('/reports/{report}', [BackofficeReportController::class, 'show'])->name('reports.show');
            Route::patch('/reports/{report}/status', [BackofficeReportController::class, 'updateStatus'])->name('reports.status');
            Route::post('/reports/{report}/messages', [BackofficeReportController::class, 'storeMessage'])->name('reports.messages.store');
            Route::post('/reports/{report}/notes', [BackofficeReportController::class, 'storeInternalNote'])->name('reports.notes.store');
        });
});

Route::prefix('portal/{tenant:slug}')
    ->name('portal.ui.')
    ->group(function (): void {
        Route::get('/', [PortalUiController::class, 'create'])->name('create');
        Route::post('/submit', [PortalUiController::class, 'store'])->name('store')->middleware('throttle:5,1');
        Route::get('/confirmation/{publicCode}', [PortalUiController::class, 'confirmation'])->name('confirmation');
        Route::get('/access', [PortalUiController::class, 'accessForm'])->name('access.form');
        Route::post('/access', [PortalUiController::class, 'access'])->name('access');
        Route::get('/reports/{publicCode}', [PortalUiController::class, 'showCase'])->name('case');
        Route::post('/reports/{publicCode}/messages', [PortalUiController::class, 'storeMessage'])->name('messages.store');
    });

Route::prefix('portal/{tenant:slug}')
    ->middleware('throttle:20,1')
    ->withoutMiddleware([\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class])
    ->group(function (): void {
        Route::post('/reports', [PublicReportController::class, 'store'])->middleware('throttle:5,1');
        Route::post('/reports/access', [PublicReportController::class, 'show']);
        Route::post('/reports/messages', [PublicReportController::class, 'storeMessage']);
    });
