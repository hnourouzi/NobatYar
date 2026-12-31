<?php

namespace App\Actions\Appointments;

use App\Models\Service;
use Illuminate\Validation\ValidationException;

/**
 * Aggregate price and duration for a set of service IDs.
 *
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
        if (empty($serviceIds)) {
            return [
                'price' => 0,
                'duration' => 0,
            ];
        }

        $serviceIds = array_unique($serviceIds);

        $services = Service::query()->whereIn('id', $serviceIds)->where('is_active', true)->get();

        if ($services->count() !== count($serviceIds)) {
            throw ValidationException::withMessages([
                'service_ids' => 'One or more selected services are invalid or inactive.',
            ]);
        }

        return [
            'price' => $services->sum('price'),
            'duration' => $services->sum('duration'),
        ];
    }
}
