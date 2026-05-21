<?php

namespace App\Enums;

enum ReportAttachmentVisibility: string
{
    case Reporter = 'reporter';
    case Managers = 'managers';
    case Internal = 'internal';
}
