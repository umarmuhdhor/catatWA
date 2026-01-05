<?php

namespace App\Chat;

use App\Chat\Contracts\ParserInterface;
use App\Chat\Parsers\AiCommandParser;
use App\Chat\Parsers\ExpenseParser;
use App\Chat\Parsers\TaskParser;
use App\Enums\ParseIntent;

class ParserRegistry
{
    public function forIntent(ParseIntent $intent): ?ParserInterface
    {
        return match ($intent) {
            ParseIntent::TASK => app(TaskParser::class),
            ParseIntent::EXPENSE => app(ExpenseParser::class),
            ParseIntent::AI => app(AiCommandParser::class),
            default => null,
        };
    }
}
