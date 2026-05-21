<?php

namespace Tests\Feature;

use App\Enums\SystemRole;
use App\Models\Tenant;
use App\Models\TenantUser;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class BackofficeTenantMiddlewareTest extends TestCase
{
    use RefreshDatabase;

    public function test_backoffice_requires_tenant_context_for_non_super_admin(): void
    {
        $this->seed(\Database\Seeders\DatabaseSeeder::class);

        $tenant = Tenant::factory()->create();
        $user = User::factory()->create();
        $user->assignRole(SystemRole::CaseManager->value);

        TenantUser::factory()->create([
            'tenant_id' => $tenant->id,
            'user_id' => $user->id,
            'role' => SystemRole::CaseManager->value,
        ]);

        Sanctum::actingAs($user);

        $this->getJson('/backoffice/ping')
            ->assertStatus(400);
    }

    public function test_backoffice_rejects_tenant_not_associated_to_user(): void
    {
        $this->seed(\Database\Seeders\DatabaseSeeder::class);

        $memberTenant = Tenant::factory()->create(['slug' => 'member-tenant']);
        $otherTenant = Tenant::factory()->create(['slug' => 'other-tenant']);
        $user = User::factory()->create();
        $user->assignRole(SystemRole::CaseManager->value);

        TenantUser::factory()->create([
            'tenant_id' => $memberTenant->id,
            'user_id' => $user->id,
            'role' => SystemRole::CaseManager->value,
        ]);

        Sanctum::actingAs($user);

        $this->withHeader('X-Tenant-Slug', $otherTenant->slug)
            ->getJson('/backoffice/ping')
            ->assertStatus(403);
    }

    public function test_backoffice_accepts_valid_tenant_context(): void
    {
        $this->seed(\Database\Seeders\DatabaseSeeder::class);

        $tenant = Tenant::factory()->create(['slug' => 'valid-tenant']);
        $user = User::factory()->create();
        $user->assignRole(SystemRole::TenantAdmin->value);

        TenantUser::factory()->create([
            'tenant_id' => $tenant->id,
            'user_id' => $user->id,
            'role' => SystemRole::TenantAdmin->value,
        ]);

        Sanctum::actingAs($user);

        $this->withHeader('X-Tenant-Slug', $tenant->slug)
            ->getJson('/backoffice/ping')
            ->assertOk()
            ->assertJsonPath('tenant', $tenant->slug)
            ->assertJsonPath('user_id', $user->id);
    }
}
