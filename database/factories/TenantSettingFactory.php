<?php

namespace Database\Factories;

use App\Models\Tenant;
use Illuminate\Database\Eloquent\Factories\Factory;

class TenantSettingFactory extends Factory
{
    public function definition(): array
    {
        return [
            'tenant_id' => Tenant::factory(),
            'public_portal_enabled' => true,
            'allow_anonymous_reports' => true,
            'retention_days' => 1825,
            'contact_email' => $this->faker->companyEmail(),
            'settings' => [],
        ];
    }
}
