<?php

namespace Tests\Feature;

use App\Models\Report;
use App\Models\Tenant;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReporterAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_reporter_can_access_only_with_public_code_and_correct_secret(): void
    {
        $tenant = Tenant::factory()->create();
        $report = Report::factory()
            ->forTenant($tenant)
            ->withSecret('correct-secret')
            ->create(['public_code' => 'WB-TEST12345']);

        $foundReport = Report::query()
            ->forTenant($tenant)
            ->where('public_code', 'WB-TEST12345')
            ->firstOrFail();

        $this->assertTrue($foundReport->canBeAccessedByReporter('correct-secret'));
        $this->assertFalse($foundReport->canBeAccessedByReporter('wrong-secret'));
        $this->assertArrayNotHasKey('access_secret_hash', $foundReport->toArray());
        $this->assertSame($report->id, $foundReport->id);
    }
}
