<?php

namespace App\DTOs\Appointments;

/**
 * Data transfer object for booking a new appointment.
 */
final class BookAppointmentData
{
    /**
     * @param  array<int>  $serviceIds
     */
    public function __construct(
        public ?int $customerId,
        public ?string $customerName,
        public ?string $customerPhone,
        public string $appointmentDate,
        public string $startTime,
        public array $serviceIds,
        public ?string $notes = null,
    ) {}

    /**
     * Create an instance from an associative array.
     *
     * @param  array<string, mixed>  $data
     */
    public static function from(array $data): self
    {
        return new self(
            customerId: isset($data['customer_id']) ? (int) $data['customer_id'] : null,
            customerName: $data['customer_name'] ?? null,
            customerPhone: $data['customer_phone'] ?? null,
            appointmentDate: $data['appointment_date'],
            startTime: $data['start_time'],
            serviceIds: array_map('intval', $data['service_ids']),
            notes: $data['notes'] ?? null,
        );
    }
}
