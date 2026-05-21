<?php

namespace App\Enums;

enum ReporterType: string
{
    case Anonymous = 'anonymous';
    case Identified = 'identified';
}
