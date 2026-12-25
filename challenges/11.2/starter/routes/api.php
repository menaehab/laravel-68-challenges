<?php

use App\Services\SettingsService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/settings/check', function (Request $request, SettingsService $settings) {
    if ($request->has('override_max')) {
        $settings->override('max_items', (int) $request->query('override_max'));
    }

    return response()->json([
        'max_items' => $settings->getInt('max_items', 10),
        'feature_enabled' => $settings->getBool('feature_enabled', false),
    ]);
});
