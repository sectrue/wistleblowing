<?php

namespace App\Models;

use App\Models\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TenantSetting extends Model
{
    use BelongsToTenant;
    use HasFactory;

    protected $fillable = [
        'tenant_id',
        'public_portal_enabled',
        'allow_anonymous_reports',
        'retention_days',
        'contact_email',
        'settings',
    ];

    protected $casts = [
        'public_portal_enabled' => 'boolean',
        'allow_anonymous_reports' => 'boolean',
        'retention_days' => 'integer',
        'settings' => 'array',
    ];
}
