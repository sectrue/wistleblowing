<?php

namespace App\Models;

use App\Enums\ReporterType;
use App\Enums\ReportStatus;
use App\Models\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class Report extends Model
{
    use BelongsToTenant;
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'tenant_id',
        'report_category_id',
        'public_code',
        'access_secret_hash',
        'status',
        'reporter_type',
        'reported_at',
        'last_reporter_access_at',
        'last_manager_access_at',
        'subject',
        'description',
        'reporter_sensitive_data',
        'involved_sensitive_data',
    ];

    protected $hidden = [
        'access_secret_hash',
    ];

    protected $casts = [
        'status' => ReportStatus::class,
        'reporter_type' => ReporterType::class,
        'reported_at' => 'datetime',
        'last_reporter_access_at' => 'datetime',
        'last_manager_access_at' => 'datetime',
        'reporter_sensitive_data' => 'array',
        'involved_sensitive_data' => 'array',
    ];

    public static function generatePublicCode(): string
    {
        return 'WB-'.Str::upper(Str::random(10));
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(ReportCategory::class, 'report_category_id');
    }

    public function messages(): HasMany
    {
        return $this->hasMany(ReportMessage::class);
    }

    public function attachments(): HasMany
    {
        return $this->hasMany(ReportAttachment::class);
    }

    public function events(): HasMany
    {
        return $this->hasMany(ReportEvent::class);
    }

    public function canBeAccessedByReporter(string $secret): bool
    {
        return Hash::check($secret, $this->access_secret_hash);
    }

    public function markReporterAccessed(): void
    {
        $this->forceFill(['last_reporter_access_at' => now()])->save();
    }
}
