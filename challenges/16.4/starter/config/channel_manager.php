<?php

return [
    'base_url' => env('CHANNEL_API_URL', 'https://channel.example.test/api'),
    'webhook_secret' => env('CHANNEL_WEBHOOK_SECRET', 'chsec_test_secret'),
    'tolerance_seconds' => 300,
    'fresh_seconds' => 300,
    'stale_seconds' => 3600,
];
