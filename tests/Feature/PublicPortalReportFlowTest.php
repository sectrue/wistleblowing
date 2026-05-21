<?php

namespace Tests\Feature;

use App\Enums\ReporterType;
use App\Models\Report;
use App\Models\Tenant;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PublicPortalReportFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_reporter_can_create_and_read_report_using_public_code_and_secret(): void
    {
        Storage::fake('local');
        $tenant = Tenant::factory()->create(['slug' => 'acme']);

        $create = $this->postJson('/portal/acme/reports', [
            'reporter_type' => ReporterType::Identified->value,
            'subject' => 'Potential procurement breach',
            'description' => 'Detailed description of the issue with enough characters.',
            'reporter' => [
                'name' => 'Mario Rossi',
                'email' => 'mario@example.com',
            ],
            'attachments' => [UploadedFile::fake()->create('proof.pdf', 100, 'application/pdf')],
        ]);

        $create->assertCreated()
            ->assertJsonStructure(['public_code', 'secret', 'status', 'reported_at'])
            ->assertJsonMissingPath('id');

        $publicCode = $create->json('public_code');
        $secret = $create->json('secret');

        $this->assertNotEmpty($publicCode);
        $this->assertNotEmpty($secret);

        $show = $this->postJson('/portal/acme/reports/access', [
            'public_code' => $publicCode,
            'secret' => $secret,
        ]);

        $show->assertOk()
            ->assertJsonPath('report.public_code', $publicCode)
            ->assertJsonPath('report.status', 'received')
            ->assertJsonMissingPath('report.id');

        $report = Report::query()->where('public_code', $publicCode)->firstOrFail();
        $this->assertNotNull($report->last_reporter_access_at);
    }

    public function test_reporter_cannot_access_report_with_wrong_secret(): void
    {
        $tenant = Tenant::factory()->create(['slug' => 'acme']);
        $report = Report::factory()->forTenant($tenant)->withSecret('correct-secret-123456')->create();

        $this->postJson('/portal/acme/reports/access', [
            'public_code' => $report->public_code,
            'secret' => 'wrong-secret-123456',
        ])->assertStatus(403);
    }

    public function test_reporter_can_post_message_with_valid_credentials(): void
    {
        $tenant = Tenant::factory()->create(['slug' => 'acme']);
        $report = Report::factory()->forTenant($tenant)->withSecret('correct-secret-123456')->create();

        $this->postJson('/portal/acme/reports/messages', [
            'public_code' => $report->public_code,
            'secret' => 'correct-secret-123456',
            'body' => 'I am adding more details for the investigation.',
        ])->assertCreated()
            ->assertJsonPath('message.direction', 'reporter_to_manager');

        $this->assertDatabaseHas('report_messages', [
            'report_id' => $report->id,
            'tenant_id' => $tenant->id,
            'body' => 'I am adding more details for the investigation.',
        ]);
    }

    public function test_public_report_creation_is_rate_limited(): void
    {
        $tenant = Tenant::factory()->create(['slug' => 'acme']);
        $rateLimited = false;

        for ($i = 0; $i < 6; $i++) {
            $response = $this->withServerVariables(['REMOTE_ADDR' => '10.10.10.10'])->postJson('/portal/acme/reports', [
                'reporter_type' => ReporterType::Anonymous->value,
                'description' => 'This is a valid anonymous report body with enough content.',
            ]);

            if ($response->status() === 429) {
                $rateLimited = true;
                break;
            }
        }

        $this->assertTrue($rateLimited, 'Expected public report creation to be rate limited within 6 requests.');
    }
}
