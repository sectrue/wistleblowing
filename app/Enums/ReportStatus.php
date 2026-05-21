<?php

namespace App\Enums;

enum ReportStatus: string
{
    case Received = 'received';
    case InReview = 'in_review';
    case WaitingForReporter = 'waiting_for_reporter';
    case UnderInvestigation = 'under_investigation';
    case Closed = 'closed';
    case Archived = 'archived';
}
