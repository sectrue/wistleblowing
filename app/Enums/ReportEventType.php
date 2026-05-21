<?php

namespace App\Enums;

enum ReportEventType: string
{
    case Created = 'created';
    case ViewedByReporter = 'viewed_by_reporter';
    case ViewedByManager = 'viewed_by_manager';
    case StatusChanged = 'status_changed';
    case MessageAdded = 'message_added';
    case AttachmentAdded = 'attachment_added';
}
