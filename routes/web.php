<?php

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
