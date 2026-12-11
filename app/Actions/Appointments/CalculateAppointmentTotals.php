<?php

namespace App\Actions\Appointments;

/**
 * Aggregate price and duration for a set of service IDs.
 */
class CalculateAppointmentTotals
{
    /**
     * Calculate total price and duration for the given services.
     *
     * @param  array<int>  $serviceIds
     * @return array{price: float, duration: int}
     */
    public function handle(array $serviceIds): array
    {
        //
    }
}
