<?php

namespace App\Http\Controllers\Api;

use App\Enums\MessageDirection;
use App\Enums\ParseIntent;
use App\Enums\ParseStatus;
use App\Http\Controllers\Controller;
use App\Integrations\Fonnte\FonnteClient;
use App\Models\Message;
use App\Models\WhatsAppAccount;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class FonnteWebhookController extends Controller
{
    public function handle(Request $request, FonnteClient $fonnte)
    {
        // Fonnte contoh payload: device, sender, message, text, member, name, location, dll. :contentReference[oaicite:5]{index=5}
        $raw = $request->getContent();
        $payload = $request->all(); // support json/form-data

        // Normalize fields
        $device = (string) ($payload['device'] ?? '');
        $senderChat = (string) ($payload['sender'] ?? '');   // chat id (bisa nomor / group)
        $member = (string) ($payload['member'] ?? '');       // pengirim di group (jika ada)
        $sender = $member !== '' ? $member : $senderChat;    // kita pakai “si pengirim sebenarnya”
        $name = (string) ($payload['name'] ?? '');

        $textMessage = (string) ($payload['message'] ?? '');
        $buttonText = (string) ($payload['text'] ?? ''); // button text
        $rawText = $textMessage !== '' ? $textMessage : $buttonText;

        // Sanitasi minimal (hindari HTML injection/garbage)
        $rawText = trim(strip_tags($rawText));
        if (strlen($rawText) > 2000) {
            $rawText = substr($rawText, 0, 2000);
        }

        $inboxId = $payload['inboxid'] ?? null; // jika inbox aktif (optional)
        $providerMessageId = $payload['id'] ?? null; // optional (tidak selalu ada)

        // Idempotency: dedupe hash harus STABIL saat retry
        // Hindari memasukkan timestamp/random dari payload.
        $dedupeSource = implode('|', [
            'IN',
            'whatsapp',
            $device,
            $senderChat,
            $member,
            $rawText,
            (string) ($payload['url'] ?? ''),
            (string) ($payload['filename'] ?? ''),
            (string) ($payload['extension'] ?? ''),
            (string) ($inboxId ?? ''),
        ]);
        $dedupeHash = hash('sha256', $dedupeSource);

        // Link ke whatsapp account (kalau sudah di-seed)
        $waAccount = WhatsAppAccount::where('wa_identifier', $sender)->first();

        // Upsert message (idempotent)
        $existing = Message::where('dedupe_hash', $dedupeHash)->first();
        if ($existing) {
            // Duplicate webhook retry → jangan balas berulang (mengurangi spam)
            return response()->json(['ok' => true, 'duplicate' => true]);
        }

        $msg = Message::create([
            'whatsapp_account_id' => $waAccount?->id,
            'channel' => 'whatsapp',
            'direction' => MessageDirection::IN,
            'sender_identifier' => $sender,
            'sender_name' => $name ?: null,
            'raw_text' => $rawText !== '' ? $rawText : null,
            'provider_message_id' => $providerMessageId,
            'provider_inbox_id' => $inboxId,
            'dedupe_hash' => $dedupeHash,
            'parsed_intent' => ParseIntent::UNKNOWN,
            'parse_status' => ParseStatus::RECEIVED,
            'meta_json' => [
                'payload' => $payload,
                'meta' => [
                    'ip' => $request->ip(),
                    'user_agent' => $request->userAgent(),
                ],
            ],
        ]);

        // update last seen
        if ($waAccount) {
            $waAccount->forceFill(['last_seen_at' => now()])->save();
        }

        // Reply minimal (untuk memastikan end-to-end jalan)
        // NOTE: target untuk reply = sender (pengirim sebenarnya).
        if ($sender !== '') {
            $help = "✅ Pesan diterima.\n\n"
                . "Contoh format MVP:\n"
                . "- Tugas: task: Kerjakan Bab 2 besok 21:00\n"
                . "- Expense: exp 25000 makan siang\n"
                . "- Ringkas: ringkas hari ini\n\n"
                . "Kalau format belum cocok, nanti kamu bisa ubah rules di config.";

            $sendRes = $fonnte->sendMessage($sender, $help, is_string($inboxId) ? $inboxId : null);

            // (opsional tapi bagus) simpan outbound log
            Message::create([
                'whatsapp_account_id' => $waAccount?->id,
                'channel' => 'whatsapp',
                'direction' => MessageDirection::OUT,
                'sender_identifier' => $sender, // target
                'raw_text' => $help,
                'dedupe_hash' => hash('sha256', 'OUT|' . $sender . '|' . microtime(true) . '|' . Str::random(16)),
                'parsed_intent' => ParseIntent::AI, // hanya label log
                'parse_status' => $sendRes['ok'] ? ParseStatus::PROCESSED : ParseStatus::FAILED,
                'parse_error' => $sendRes['ok'] ? null : 'Fonnte send failed',
                'meta_json' => ['send_response' => $sendRes],
                'processed_at' => now(),
            ]);
        }

        return response()->json(['ok' => true, 'message_id' => $msg->id]);
    }
}
