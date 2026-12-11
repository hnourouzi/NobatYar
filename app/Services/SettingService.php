<?php

namespace App\Services;

/**
 * Application settings persistence and helpers.
 */
class SettingService
{
    /**
     * Get a setting value by key.
     *
     * @param  mixed  $default  Default when the key is missing.
     */
    public function get(string $key, mixed $default = null): mixed
    {
        //
    }

    /**
     * Persist a setting value.
     */
    public function set(string $key, mixed $value): void
    {
        //
    }

    /**
     * Get the configured gap between appointments in minutes.
     */
    public function getGapMinutes(): int
    {
        //
    }

    /**
     * Get working hours configuration.
     *
     * @return array<string, mixed>
     */
    public function getWorkingHours(): array
    {
        //
    }

    /**
     * Get all settings as key => value pairs.
     *
     * @return array<string, mixed>
     */
    public function all(): array
    {
        //
    }
}
