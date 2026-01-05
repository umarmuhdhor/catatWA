<?php

namespace App\Chat\Support;

class AmountNormalizer
{
    public static function toRupiahInt(string $raw): ?int
    {
        $s = strtolower(trim($raw));
        $s = str_replace(['rp', 'rupiah', ' '], '', $s);

        // 25k / 25rb => 25000
        if (preg_match('/^(\d+)(k|rb)$/', $s, $m)) {
            return ((int)$m[1]) * 1000;
        }

        // 25.000 / 25,000 / 25000
        $digits = preg_replace('/[^\d]/', '', $s);
        if ($digits === '') return null;

        $val = (int) $digits;
        return $val > 0 ? $val : null;
    }
}
