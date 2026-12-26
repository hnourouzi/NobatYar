<?php

namespace App\DTOs\Customers;

/**
 * Data transfer object for customer create/update payloads.
 */
final class CustomerData
{
    public function __construct(
        public string $name,
        public string $phone,
    ) {}

    /**
     * Create an instance from an associative array.
     *
     * @param  array<string, mixed>  $data
     * @return self
     */
    public static function from(array $data): self
    {
        return new self(
            name    : $data['name'],
            phone   : $data['phone'],
        );
    }
}
