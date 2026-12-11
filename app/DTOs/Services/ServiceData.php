<?php

namespace App\DTOs\Services;

/**
 * Data transfer object for barber service definitions.
 */
final class ServiceData
{
    public function __construct(
        public string $title,
        public string $price,
        public int $duration,
        public bool $isActive = true,
    ) {}

    /**
     * Create an instance from an associative array.
     *
     * @param  array<string, mixed>  $data
     * @return self
     */
    public static function from(array $data): self
    {
        //
    }
}
