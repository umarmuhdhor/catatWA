<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VerifyFonnteSecret
{
    public function handle(Request $request, Closure $next): Response
    {
        $expected = config('fonnte.webhook_secret');

        // Kalau kamu belum set, ini bahaya. Fail fast.
        if (!$expected) {
            abort(500, 'FONNTE_WEBHOOK_SECRET is not configured.');
        }

        // Support beberapa opsi:
        // - query param ?key=...
        // - header X-Fonnte-Secret: ...
        // - body secret: ...
        $provided =
            $request->query('key')
            ?? $request->header('X-Fonnte-Secret')
            ?? $request->input('secret');

        if (!hash_equals($expected, (string) $provided)) {
            abort(403, 'Invalid webhook secret.');
        }

        return $next($request);
    }
}
