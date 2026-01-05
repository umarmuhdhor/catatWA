<?php

return [
    'router' => [
        // keyword untuk menentukan intent
        'task' => [
            '/^\s*(?:\/?task|tugas)\b/i',
            '/\b(?:deadline|besok|hari ini|lusa)\b/i',
        ],
        'expense' => [
            '/^\s*(?:\/?exp|\/?expense|pengeluaran)\b/i',
            '/\b(?:rp|rupiah)\b/i',
        ],
        'ai' => [
            '/^\s*(?:\/?ai|ringkas|summary)\b/i',
        ],
    ],

    'task' => [
        'create' => [
            // contoh:
            // task: Kerjakan Bab 2 besok 21:00
            // tugas kerjakan laporan 2026-01-10 09:00
            'patterns' => [
                '/^\s*(?:\/?task|tugas)\s*[:\-]?\s*(?<title>.+?)\s*(?<when>(?:hari ini|besok|lusa|\d{4}-\d{2}-\d{2}|\d{1,2}\/\d{1,2}(?:\/\d{2,4})?))?\s*(?<time>\d{1,2}:\d{2})?\s*$/i',
            ],
        ],
        'done' => [
            // done 12  (ref id task)
            // selesai: kerjakan bab 2
            'patterns' => [
                '/^\s*(?:done|selesai)\s*[:\-]?\s*(?<ref>\d+|.+?)\s*$/i',
            ],
        ],
    ],

    'expense' => [
        'create' => [
            // exp 25000 makan siang
            // pengeluaran rp25.000 makan
            // expense 25k makan siang (heuristic)
            'patterns' => [
                '/^\s*(?:\/?exp|\/?expense|pengeluaran)\s+(?<amount>(?:rp\s*)?[\d\.\,]+|\d+\s*(?:k|rb))\s+(?<category>[a-zA-Z0-9_\- ]+?)(?:\s+(?<note>.+))?\s*$/i',
            ],
        ],
    ],

    'ai' => [
        'daily' => [
            '/^\s*(?:ringkas|summary)\s+(?:hari\s+ini|today)\s*$/i',
        ],
        'weekly' => [
            '/^\s*(?:ringkas|summary)\s+minggu\s+ini\s*$/i',
        ],
    ],

    'limits' => [
        'max_text_len' => 2000,
    ],
];
