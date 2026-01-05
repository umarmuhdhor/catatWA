<?php

namespace App\Services;

use App\Chat\MessageRouter;
use App\Chat\ParserRegistry;
use App\Chat\DTO\MessageContext;
use App\Chat\Replies\ClarificationBuilder;
use App\Enums\ParseIntent;
use App\Enums\ParseStatus;
use App\Integrations\Fonnte\FonnteClient;
use App\Models\Message;

class InboundMessageService
{
    public function __construct(
        private MessageRouter $router,
        private ParserRegistry $parsers,
        private FonnteClient $fonnte,
        private TaskService $tasks,
        private ExpenseService $expenses,
        private AiAssistantService $ai,
    ) {}

    public function process(Message $msg): void
    {
        // resolve user via whatsapp account (seed kamu sudah bikin mapping)
        $user = $msg->whatsappAccount?->user;

        $ctx = new MessageContext(
            message: $msg,
            user: $user,
            senderIdentifier: $msg->sender_identifier,
            senderName: $msg->sender_name,
            text: $msg->raw_text,
            payload: $msg->meta_json['payload'] ?? []
        );

        // kalau belum terhubung ke user → jangan bikin data
        if (!$user) {
            $msg->update([
                'parsed_intent' => ParseIntent::UNKNOWN,
                'parse_status' => ParseStatus::NEEDS_INPUT,
                'parse_error' => 'Sender not linked to any user',
                'parsed_at' => now(),
            ]);

            $this->reply($msg->sender_identifier, "Nomor ini belum terhubung ke akun CatatWA.\nLogin ke web lalu hubungkan nomor WA kamu.", $msg->provider_inbox_id);
            return;
        }

        // route
        $intent = $this->router->route($ctx);
        $msg->update([
            'parsed_intent' => $intent,
            'parse_status' => ParseStatus::ROUTED,
        ]);

        $parser = $this->parsers->forIntent($intent);
        if (!$parser) {
            $msg->update([
                'parse_status' => ParseStatus::FAILED,
                'parse_error' => 'No parser for intent',
                'parsed_at' => now(),
            ]);
            $this->reply($msg->sender_identifier, ClarificationBuilder::unknown(), $msg->provider_inbox_id);
            return;
        }

        $result = $parser->parse($ctx);
        $msg->update(['parsed_at' => now()]);

        if ($result->status === 'NEEDS_INPUT') {
            $msg->update([
                'parse_status' => ParseStatus::NEEDS_INPUT,
                'parse_error' => $result->error ? ($result->error . ' missing: ' . implode(',', $result->missing)) : ('missing: ' . implode(',', $result->missing)),
            ]);
            $this->reply($msg->sender_identifier, ClarificationBuilder::forMissing($intent, $result->missing), $msg->provider_inbox_id);
            return;
        }

        if ($result->status === 'FAILED') {
            $msg->update([
                'parse_status' => ParseStatus::FAILED,
                'parse_error' => $result->error,
            ]);
            $this->reply($msg->sender_identifier, ClarificationBuilder::unknown(), $msg->provider_inbox_id);
            return;
        }

        // persist
        if ($intent === ParseIntent::TASK && $result->task) {
            $task = $this->tasks->createFromDraft($user, $result->task, $msg->id);

            $msg->update([
                'parse_status' => ParseStatus::PROCESSED,
                'processed_at' => now(),
            ]);

            $deadlineText = $task->deadline_at ? $task->deadline_at->format('d/m H:i') : '-';
            $this->reply($msg->sender_identifier, "✅ Tugas tersimpan: {$task->title}\nDeadline: {$deadlineText}", $msg->provider_inbox_id);
            return;
        }

        if ($intent === ParseIntent::EXPENSE && $result->expense) {
            $exp = $this->expenses->createFromDraft($user, $result->expense, $msg->id);

            $msg->update([
                'parse_status' => ParseStatus::PROCESSED,
                'processed_at' => now(),
            ]);

            $this->reply($msg->sender_identifier, "✅ Pengeluaran tersimpan: Rp" . number_format($exp->amount, 0, ',', '.') . " ({$exp->category})", $msg->provider_inbox_id);
            return;
        }

        if ($intent === ParseIntent::AI && $result->ai) {
            $out = match ($result->ai['command'] ?? null) {
                'daily_summary' => $this->ai->dailySummary($user),
                'weekly_summary' => $this->ai->weeklySummary($user),
                default => "Perintah AI belum didukung.",
            };

            $msg->update([
                'parse_status' => ParseStatus::PROCESSED,
                'processed_at' => now(),
            ]);

            $this->reply($msg->sender_identifier, $out, $msg->provider_inbox_id);
            return;
        }

        // fallback safety
        $msg->update([
            'parse_status' => ParseStatus::FAILED,
            'parse_error' => 'Unhandled parse result',
        ]);
        $this->reply($msg->sender_identifier, ClarificationBuilder::unknown(), $msg->provider_inbox_id);
    }

    private function reply(string $target, string $text, ?string $inboxId): void
    {
        if ($target === '') return;
        $this->fonnte->sendMessage($target, $text, is_string($inboxId) ? $inboxId : null);
    }
}
