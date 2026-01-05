<?php

namespace App\Chat\Replies;

use App\Enums\ParseIntent;

class ClarificationBuilder
{
    public static function forMissing(ParseIntent $intent, array $missing): string
    {
        $missing = array_values(array_unique($missing));

        if ($intent === ParseIntent::EXPENSE) {
            if (in_array('amount', $missing, true) && in_array('category', $missing, true)) {
                return "Aku butuh **nominal** dan **kategori**.\nContoh: exp 25000 makan siang";
            }
            if (in_array('amount', $missing, true)) {
                return "Nominal berapa?\nContoh: exp 25000 makan siang";
            }
            if (in_array('category', $missing, true)) {
                return "Kategorinya apa?\nContoh: exp 25000 makan siang";
            }
        }

        if ($intent === ParseIntent::TASK) {
            if (in_array('title', $missing, true)) {
                return "Judul tugasnya apa?\nContoh: task: Kerjakan Bab 2 besok 21:00";
            }
        }

        return "Aku butuh info tambahan.\nContoh: task: Kerjakan Bab 2 besok 21:00 | exp 25000 makan siang";
    }

    public static function unknown(): string
    {
        return "Aku belum paham formatnya.\n\nContoh:\n- task: Kerjakan Bab 2 besok 21:00\n- exp 25000 makan siang\n- ringkas hari ini";
    }
}
