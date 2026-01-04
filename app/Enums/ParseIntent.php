<?php

namespace App\Enums;

enum ParseIntent: string
{
    case TASK = 'TASK';
    case EXPENSE = 'EXPENSE';
    case AI = 'AI';
    case UNKNOWN = 'UNKNOWN';
}
