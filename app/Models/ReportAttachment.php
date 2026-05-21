<?php

namespace App\Models;

use App\Enums\ReportAttachmentVisibility;
use App\Models\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReportAttachment extends Model
{
    use BelongsToTenant;
    use HasFactory;

    protected $fillable = [
        'tenant_id',
        'report_id',
        'uploaded_by_user_id',
        'uploaded_by_reporter',
        'visibility',
        'disk',
        'path',
        'original_name',
        'mime_type',
        'size',
        'checksum',
    ];

    protected $casts = [
        'uploaded_by_reporter' => 'boolean',
        'visibility' => ReportAttachmentVisibility::class,
        'size' => 'integer',
    ];

    public function report(): BelongsTo
    {
        return $this->belongsTo(Report::class);
    }

    public function uploadedByUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by_user_id');
    }
}
