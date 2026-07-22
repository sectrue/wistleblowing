<?php

namespace Database\Seeders;

use App\Enums\SystemRole;
use App\Models\ReportCategory;
use App\Models\Tenant;
use App\Models\TenantSetting;
use App\Models\TenantUser;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DemoBackofficeSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(RolesAndPermissionsSeeder::class);

        $tenant = Tenant::query()->firstOrCreate(
            ['slug' => 'acme'],
            [
                'uuid' => (string) Str::uuid(),
                'name' => 'ACME S.p.A.',
                'is_active' => true,
            ]
        );

        TenantSetting::query()->firstOrCreate(
            ['tenant_id' => $tenant->id],
            [
                'public_portal_enabled' => true,
                'allow_anonymous_reports' => true,
                'retention_days' => 1825,
                'contact_email' => 'compliance@acme.test',
            ]
        );

        ReportCategory::query()->firstOrCreate(
            ['tenant_id' => $tenant->id, 'slug' => 'violazioni-aziendali'],
            [
                'name' => 'Violazioni aziendali',
                'description' => 'Comportamenti contrari a leggi, policy o procedure interne.',
                'is_active' => true,
            ]
        );

        $user = User::query()->firstOrCreate(
            ['email' => 'case.manager@acme.test'],
            [
                'name' => 'Case Manager ACME',
                'password' => Hash::make('password'),
            ]
        );

        $user->assignRole(SystemRole::CaseManager->value);

        TenantUser::query()->firstOrCreate(
            ['tenant_id' => $tenant->id, 'user_id' => $user->id],
            [
                'role' => SystemRole::CaseManager->value,
                'is_active' => true,
            ]
        );
    }
}

