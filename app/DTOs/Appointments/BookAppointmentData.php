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
        public int     $customerId,
        public string  $appointmentDate,
        public string  $startTime,
        public array   $serviceIds,
        public ?string $notes = null,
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
            customerId        : $data['customer_id'],
            appointmentDate   : $data['appointment_date'],
            startTime         : $data['start_time'],
            serviceIds        : $data['service_ids'],
            notes             : $data['notes'],
        );
    }
}
