<?php

namespace App\Chat\Parsers;

use App\Chat\Contracts\ParserInterface;
use App\Chat\DTO\MessageContext;
use App\Chat\DTO\ParseResult;

class AiCommandParser implements ParserInterface
{
    public function parse(MessageContext $ctx): ParseResult
    {
        $text = strtolower(trim((string)$ctx->text));

        foreach (config('chat_rules.ai.daily', []) as $p) {
            if (@preg_match($p, $text) && preg_match($p, $text)) {
                return new ParseResult(status: 'OK', ai: ['command' => 'daily_summary']);
            }
        }

        foreach (config('chat_rules.ai.weekly', []) as $p) {
            if (@preg_match($p, $text) && preg_match($p, $text)) {
                return new ParseResult(status: 'OK', ai: ['command' => 'weekly_summary']);
            }
        }

        return ParseResult::fail('Perintah AI tidak dikenali.');
    }
}
