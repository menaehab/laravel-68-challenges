<?php

namespace App\Services;

class SettingsService
{
    public function getInt(string $key, int $default = 0): int
    {
        // TODO: Load settings from DB once per request and return integer value or default.
        return $default;
    }

    public function getBool(string $key, bool $default = false): bool
    {
        // TODO: Load settings from DB once per request and return boolean value or default.
        return $default;
    }
}
