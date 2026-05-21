<?php

namespace App\Models;

use App\Enums\ReportEventType;
use App\Enums\ReportStatus;
use App\Models\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReportEvent extends Model
{
    use BelongsToTenant;
    use HasFactory;

    protected $fillable = [
        'tenant_id',
        'report_id',
        'user_id',
        'event_type',
        'from_status',
        'to_status',
        'metadata',
    ];

    protected $casts = [
        'event_type' => ReportEventType::class,
        'from_status' => ReportStatus::class,
        'to_status' => ReportStatus::class,
        'metadata' => 'array',
    ];

    public function report(): BelongsTo
    {
        return $this->belongsTo(Report::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
