<?php

namespace Tests\Feature;

use App\Enums\SystemRole;
use App\Models\Report;
use App\Models\Tenant;
use App\Models\TenantUser;
use App\Models\User;
use App\Support\TenantContext;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;
use Tests\TestCase;

class ReportPolicyTest extends TestCase
{
    use RefreshDatabase;

    public function test_case_manager_can_view_report_only_inside_current_tenant_context(): void
    {
        $this->seed(\Database\Seeders\DatabaseSeeder::class);

        $tenantA = Tenant::factory()->create();
        $tenantB = Tenant::factory()->create();
        $user = User::factory()->create();
        $user->assignRole(SystemRole::CaseManager->value);

        TenantUser::factory()->create([
            'tenant_id' => $tenantA->id,
            'user_id' => $user->id,
            'role' => SystemRole::CaseManager->value,
        ]);

        $reportA = Report::factory()->forTenant($tenantA)->create();
        $reportB = Report::factory()->forTenant($tenantB)->create();

        TenantContext::set($tenantA->id);

        $this->assertTrue(Gate::forUser($user)->allows('view', $reportA));
        $this->assertFalse(Gate::forUser($user)->allows('view', $reportB));

        TenantContext::clear();
    }

    public function test_auditor_cannot_update_reports(): void
    {
        $this->seed(\Database\Seeders\DatabaseSeeder::class);

        $tenant = Tenant::factory()->create();
        $user = User::factory()->create();
        $user->assignRole(SystemRole::Auditor->value);

        TenantUser::factory()->create([
            'tenant_id' => $tenant->id,
            'user_id' => $user->id,
            'role' => SystemRole::Auditor->value,
        ]);

        $report = Report::factory()->forTenant($tenant)->create();
        TenantContext::set($tenant->id);

        $this->assertFalse(Gate::forUser($user)->allows('update', $report));

        TenantContext::clear();
    }
}
