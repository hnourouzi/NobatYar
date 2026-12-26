<?php

namespace App\DTOs\Appointments;

use App\Enums\AppointmentStatus;

/**
 * Data transfer object for updating an existing appointment.
 */
final class UpdateAppointmentData
{
    /**
     * @param  array<int>|null  $serviceIds
     */
    public function __construct(
        public ?string            $appointmentDate = null,
        public ?string            $startTime = null,
        public ?array             $serviceIds = null,
        public ?string            $notes = null,
        public ?AppointmentStatus $status = null,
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
            appointmentDate  : $data['appointment_date'],
            startTime        : $data['start_time'],
            serviceIds       : $data['service_ids'],
            notes            : $data['notes'],
            status           : $data['status'] ? AppointmentStatus::from($data['status']) : null,
        );
    }
}
