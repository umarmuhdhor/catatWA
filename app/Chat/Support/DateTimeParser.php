<?php

namespace App\Chat\Support;

use Carbon\Carbon;
use Carbon\CarbonInterface;

class DateTimeParser
{
    public static function parseWhen(?string $when, ?string $time): ?CarbonInterface
    {
        if (!$when && !$time) return null;

        $tzNow = Carbon::now(); // app timezone Asia/Jakarta

        $date = null;
        $w = strtolower(trim((string)$when));

        if ($w === '' && $time) {
            // tanpa tanggal: asumsi hari ini
            $date = $tzNow->copy();
        } elseif (in_array($w, ['hari ini', 'today'], true)) {
            $date = $tzNow->copy();
        } elseif ($w === 'besok') {
            $date = $tzNow->copy()->addDay();
        } elseif ($w === 'lusa') {
            $date = $tzNow->copy()->addDays(2);
        } elseif (preg_match('/^\d{4}-\d{2}-\d{2}$/', $w)) {
            $date = Carbon::createFromFormat('Y-m-d', $w);
        } elseif (preg_match('/^\d{1,2}\/\d{1,2}(\/\d{2,4})?$/', $w)) {
            // dd/mm[/yyyy]
            $parts = explode('/', $w);
            $d = (int)$parts[0];
            $m = (int)$parts[1];
            $y = isset($parts[2]) ? (int)$parts[2] : (int)$tzNow->format('Y');
            if ($y < 100) $y += 2000;
            $date = Carbon::create($y, $m, $d);
        } else {
            // tidak paham tanggal
            return null;
        }

        if ($time) {
            if (preg_match('/^(\d{1,2}):(\d{2})$/', trim($time), $m)) {
                $date->setTime((int)$m[1], (int)$m[2], 0);
            }
        } else {
            // default jam kalau hanya tanggal: 21:00 (bisa kamu ubah nanti via config)
            $date->setTime(21, 0, 0);
        }

        return $date;
    }
}
