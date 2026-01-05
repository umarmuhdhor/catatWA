<?php

namespace App\Chat\Parsers;

use App\Chat\Contracts\ParserInterface;
use App\Chat\DTO\MessageContext;
use App\Chat\DTO\ParseResult;
use App\Chat\DTO\TaskDraft;
use App\Chat\Support\DateTimeParser;

class TaskParser implements ParserInterface
{
    public function parse(MessageContext $ctx): ParseResult
    {
        $text = trim((string) $ctx->text);
        if ($text === '') return ParseResult::fail('Empty message');

        // DONE command
        foreach (config('chat_rules.task.done.patterns', []) as $pattern) {
            if (@preg_match($pattern, $text) && preg_match($pattern, $text, $m)) {
                // MVP: kita belum implement update/done by WA di tahap ini,
                // tapi kita bisa tandai sebagai NEEDS_INPUT agar user pakai web dulu.
                // (atau implement di tahap berikutnya)
                return ParseResult::needs(['todo_done_not_implemented'], 'Done via WA belum diaktifkan di tahap ini.');
            }
        }

        // CREATE
        foreach (config('chat_rules.task.create.patterns', []) as $pattern) {
            if (@preg_match($pattern, $text) && preg_match($pattern, $text, $m)) {
                $title = trim($m['title'] ?? '');
                if ($title === '') {
                    return ParseResult::needs(['title'], 'Judul tugas belum ada.');
                }

                $deadline = DateTimeParser::parseWhen($m['when'] ?? null, $m['time'] ?? null);

                $draft = new TaskDraft(
                    title: $title,
                    deadlineAt: $deadline
                );

                return ParseResult::okTask($draft);
            }
        }

        return ParseResult::fail('Format tugas tidak dikenali.');
    }
}
