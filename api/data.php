<?php
header('Content-Type: application/json');

$data = [
    [
        'indicator_name' => 'Inflasi Tahunan',
        'indicator_value' => '3.45%',
        'indicator_period' => '2026 Q2',
    ],
    [
        'indicator_name' => 'Pengangguran Terbuka',
        'indicator_value' => '5.2%',
        'indicator_period' => '2026 Q2',
    ],
    [
        'indicator_name' => 'Nilai Tukar Rupiah',
        'indicator_value' => 'Rp 15.200',
        'indicator_period' => '2026-07',
    ],
    [
        'indicator_name' => 'Pertumbuhan Ekonomi',
        'indicator_value' => '4.8%',
        'indicator_period' => '2026 Q2',
    ],
    [
        'indicator_name' => 'Cadangan Devisa',
        'indicator_value' => 'USD 130 miliar',
        'indicator_period' => '2026-07',
    ],
];

echo json_encode(['data' => $data], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
