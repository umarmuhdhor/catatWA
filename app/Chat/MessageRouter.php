<?php

namespace App\Chat;

use App\Chat\DTO\MessageContext;
use App\Enums\ParseIntent;

class MessageRouter
{
    public function route(MessageContext $ctx): ParseIntent
    {
        $text = $ctx->text ?? '';
        $rules = config('chat_rules.router', []);

        foreach (['task' => ParseIntent::TASK, 'expense' => ParseIntent::EXPENSE, 'ai' => ParseIntent::AI] as $key => $intent) {
            foreach (($rules[$key] ?? []) as $pattern) {
                if (@preg_match($pattern, $text)) {
                    if (preg_match($pattern, $text)) return $intent;
                }
            }
        }

        return ParseIntent::UNKNOWN;
    }
}
