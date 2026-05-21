<?php

namespace App\Enums;

enum ReportMessageDirection: string
{
    case ReporterToManager = 'reporter_to_manager';
    case ManagerToReporter = 'manager_to_reporter';
    case InternalNote = 'internal_note';
}
