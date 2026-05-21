<?php

namespace Tests\Feature;

use App\Enums\SystemRole;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class RolesSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_roles_seed_creates_all_required_backoffice_roles(): void
    {
        $this->seed(\Database\Seeders\DatabaseSeeder::class);

        $this->assertTrue(Role::query()->where('name', SystemRole::SuperAdmin->value)->exists());
        $this->assertTrue(Role::query()->where('name', SystemRole::TenantAdmin->value)->exists());
        $this->assertTrue(Role::query()->where('name', SystemRole::CaseManager->value)->exists());
        $this->assertTrue(Role::query()->where('name', SystemRole::Auditor->value)->exists());
    }
}
