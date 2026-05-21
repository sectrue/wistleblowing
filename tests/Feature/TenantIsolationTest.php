<?php

namespace Tests\Feature;

use App\Models\Report;
use App\Models\Tenant;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TenantIsolationTest extends TestCase
{
    use RefreshDatabase;

    public function test_backoffice_report_queries_can_be_scoped_to_a_single_tenant(): void
    {
        $tenantA = Tenant::factory()->create();
        $tenantB = Tenant::factory()->create();

        $reportA = Report::factory()->forTenant($tenantA)->create();
        $reportB = Report::factory()->forTenant($tenantB)->create();

        $tenantAReports = Report::query()->forTenant($tenantA)->pluck('id');

        $this->assertTrue($tenantAReports->contains($reportA->id));
        $this->assertFalse($tenantAReports->contains($reportB->id));
        $this->assertCount(1, $tenantAReports);
    }
}
