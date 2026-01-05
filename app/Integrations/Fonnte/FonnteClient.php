<?php

namespace App\Integrations\Fonnte;

use Illuminate\Support\Facades\Http;

class FonnteClient
{
    public function sendMessage(string $target, string $message, ?string $inboxId = null): array
    {
        $token = config('fonnte.token');
        $baseUrl = rtrim(config('fonnte.base_url'), '/');

        if (!$token) {
            throw new \RuntimeException('FONNTE_TOKEN is not configured.');
        }

        $payload = [
            'target' => $target,
            'message' => $message,
            'countryCode' => '62',
        ];

        // Fonnte docs menyebut tambahan "inboxid" untuk quote reply (jika inbox aktif). :contentReference[oaicite:3]{index=3}
        if ($inboxId) {
            $payload['inboxid'] = $inboxId;
        }

        $res = Http::asForm()
            ->withHeaders([
                'Authorization' => $token,
            ])
            ->timeout(10)
            ->post($baseUrl . '/send', $payload);

        // Response biasanya JSON
        return [
            'ok' => $res->successful(),
            'status' => $res->status(),
            'body' => $res->json() ?? ['raw' => $res->body()],
        ];
    }
}
