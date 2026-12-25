<?php

return [
    'url' => env('RATES_API_URL', 'https://rates.example.test/api/rates'),
    'fresh_seconds' => 300,
    'stale_seconds' => 3600,
];
