<?php

namespace App\Services;

use App\DTOs\Appointments\BookAppointmentData;
use App\DTOs\Appointments\UpdateAppointmentData;
use App\Models\Appointment;
use Illuminate\Database\Eloquent\Collection;

/**
 * Orchestrates appointment booking, updates, and queries.
 */
class AppointmentService
{
    /**
     * Book a new appointment from the given data.
     */
    public function book(BookAppointmentData $data): Appointment
    {
        //
    }

    /**
     * Update an existing appointment.
     */
    public function update(Appointment $appointment, UpdateAppointmentData $data): Appointment
    {
        //
    }

    /**
     * Cancel an appointment with an optional reason stored on the record.
     */
    public function cancel(Appointment $appointment, ?string $reason = null): void
    {
        //
    }

    /**
     * Mark an appointment as completed.
     */
    public function complete(Appointment $appointment): void
    {
        //
    }

    /**
     * Get available time slots for a date and required duration.
     *
     * @return array<int, string>
     */
    public function getAvailableSlots(string $date, int $duration): array
    {
        //
    }

    /**
     * Get upcoming appointments ordered by date and time.
     *
     * @return Collection<int, Appointment>
     */
    public function getUpcomingAppointments(): Collection
    {
        //
    }

    /**
     * Get appointments scheduled for today.
     *
     * @return Collection<int, Appointment>
     */
    public function getTodayAppointments(): Collection
    {
        //
    }
}
