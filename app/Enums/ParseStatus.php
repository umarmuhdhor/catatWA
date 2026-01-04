<?php

namespace App\Enums;

enum ParseStatus: string
{
    case RECEIVED = 'RECEIVED';
    case ROUTED = 'ROUTED';
    case PARSED = 'PARSED';
    case NEEDS_INPUT = 'NEEDS_INPUT';
    case FAILED = 'FAILED';
    case PROCESSED = 'PROCESSED';
    case DUPLICATE = 'DUPLICATE';
}
