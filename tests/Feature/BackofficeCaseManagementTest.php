<?php

namespace Tests\Feature;

use App\Enums\ReportMessageDirection;
use App\Enums\ReportStatus;
use App\Enums\SystemRole;
use App\Models\Report;
use App\Models\Tenant;
use App\Models\TenantUser;
use App\Models\User;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BackofficeCaseManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_case_manager_can_access_dashboard_and_report_list_for_own_tenant(): void
    {
        [$tenant, $user] = $this->tenantUser(SystemRole::CaseManager->value);
        Report::factory()->forTenant($tenant)->create(['subject' => 'Procurement issue']);

        $this->actingAs($user)
            ->get(route('backoffice.dashboard', ['tenant' => $tenant->slug]))
            ->assertOk()
            ->assertSee('Dashboard');

        $this->actingAs($user)
            ->get(route('backoffice.reports.index', ['tenant' => $tenant->slug]))
            ->assertOk()
            ->assertSee('Procurement issue');
    }

    public function test_backoffice_rejects_user_not_associated_to_tenant(): void
    {
        [$tenantA, $user] = $this->tenantUser(SystemRole::CaseManager->value);
        $tenantB = Tenant::factory()->create(['slug' => 'other-tenant']);

        $this->actingAs($user)
            ->get(route('backoffice.dashboard', ['tenant' => $tenantB->slug]))
            ->assertForbidden();
    }

    public function test_case_manager_can_change_status_and_create_event(): void
    {
        $this->withoutMiddleware(ValidateCsrfToken::class);

        [$tenant, $user] = $this->tenantUser(SystemRole::CaseManager->value);
        $report = Report::factory()->forTenant($tenant)->create(['status' => ReportStatus::Received]);

        $this->actingAs($user)
            ->patch(route('backoffice.reports.status', ['tenant' => $tenant->slug, 'report' => $report]), [
                'status' => ReportStatus::InReview->value,
                'reason' => 'Presa in carico.',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('reports', [
            'id' => $report->id,
            'status' => ReportStatus::InReview->value,
        ]);
        $this->assertDatabaseHas('report_events', [
            'report_id' => $report->id,
            'to_status' => ReportStatus::InReview->value,
        ]);
    }

    public function test_case_manager_can_send_message_and_internal_note(): void
    {
        $this->withoutMiddleware(ValidateCsrfToken::class);

        [$tenant, $user] = $this->tenantUser(SystemRole::CaseManager->value);
        $report = Report::factory()->forTenant($tenant)->create();

        $this->actingAs($user)
            ->post(route('backoffice.reports.messages.store', ['tenant' => $tenant->slug, 'report' => $report]), [
                'body' => 'Abbiamo bisogno di un dettaglio ulteriore.',
            ])
            ->assertRedirect();

        $this->actingAs($user)
            ->post(route('backoffice.reports.notes.store', ['tenant' => $tenant->slug, 'report' => $report]), [
                'body' => 'Nota interna per il fascicolo.',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('report_messages', [
            'report_id' => $report->id,
            'direction' => ReportMessageDirection::ManagerToReporter->value,
        ]);
        $this->assertDatabaseHas('report_messages', [
            'report_id' => $report->id,
            'direction' => ReportMessageDirection::InternalNote->value,
        ]);
    }

    public function test_auditor_can_view_but_cannot_update_report(): void
    {
        $this->withoutMiddleware(ValidateCsrfToken::class);

        [$tenant, $user] = $this->tenantUser(SystemRole::Auditor->value);
        $report = Report::factory()->forTenant($tenant)->create();

        $this->actingAs($user)
            ->get(route('backoffice.reports.show', ['tenant' => $tenant->slug, 'report' => $report]))
            ->assertOk();

        $this->actingAs($user)
            ->patch(route('backoffice.reports.status', ['tenant' => $tenant->slug, 'report' => $report]), [
                'status' => ReportStatus::Closed->value,
            ])
            ->assertForbidden();
    }

    private function tenantUser(string $role): array
    {
        $this->seed(\Database\Seeders\DatabaseSeeder::class);

        $tenant = Tenant::factory()->create();
        $user = User::factory()->create();
        $user->assignRole($role);

        TenantUser::factory()->create([
            'tenant_id' => $tenant->id,
            'user_id' => $user->id,
            'role' => $role,
        ]);

        return [$tenant, $user];
    }
}
