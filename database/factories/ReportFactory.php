<?php

namespace Database\Factories;

use App\Enums\ReporterType;
use App\Enums\ReportStatus;
use App\Models\Report;
use App\Models\ReportCategory;
use App\Models\Tenant;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;

class ReportFactory extends Factory
{
    public function definition(): array
    {
        return [
            'tenant_id' => Tenant::factory(),
            'report_category_id' => ReportCategory::factory(),
            'public_code' => Report::generatePublicCode(),
            'access_secret_hash' => Hash::make('secret-token'),
            'status' => ReportStatus::Received,
            'reporter_type' => ReporterType::Anonymous,
            'reported_at' => now(),
            'subject' => $this->faker->sentence(6),
            'description' => $this->faker->paragraphs(3, true),
            'reporter_sensitive_data' => null,
            'involved_sensitive_data' => null,
        ];
    }

    public function forTenant(Tenant $tenant): static
    {
        return $this->state(fn (): array => [
            'tenant_id' => $tenant->id,
            'report_category_id' => ReportCategory::factory()->for($tenant),
        ]);
    }

    public function withSecret(string $secret): static
    {
        return $this->state(fn (): array => [
            'access_secret_hash' => Hash::make($secret),
        ]);
    }
}
