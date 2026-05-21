<?php

namespace App\Enums;

enum AuditAction: string
{
    case ReportCreated = 'report.created';
    case ReportViewed = 'report.viewed';
    case ReportStatusChanged = 'report.status_changed';
    case MessageCreated = 'message.created';
    case AttachmentDownloaded = 'attachment.downloaded';
    case TenantUserChanged = 'tenant_user.changed';
}
