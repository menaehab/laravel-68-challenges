<?php

return [
    'downstream_url' => env('HEALTH_DOWNSTREAM_URL', 'https://downstream.example.test/health'),
    'downstream_token' => env('HEALTH_DOWNSTREAM_TOKEN', 'super_secret_downstream_token_12345'),
];
