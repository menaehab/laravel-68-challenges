<?php

namespace App\Services;

class SettingsService
{
    public function getInt(string $key, int $default = 0): int
    {
        // TODO: Load settings once from DB, check request-only overrides first, then cached DB settings, then default.
        return $default;
    }

    public function getBool(string $key, bool $default = false): bool
    {
        // TODO: Load settings once from DB, check request-only overrides first, then cached DB settings, then default.
        return $default;
    }

    public function override(string $key, string|int|bool $value): void
    {
        // TODO: Store a request-only in-memory override without writing to the database.
    }
}
