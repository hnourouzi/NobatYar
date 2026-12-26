<?php

namespace App\Actions\Appointments;

use Illuminate\Support\Facades\DB;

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
        return [
            'price' => DB::table('services')
                ->whereIn('id', $serviceIds)
                ->sum('price'),
            'duration' => DB::table('services')
                ->whereIn('id', $serviceIds)
                ->sum('duration'),
        ];
    }
}
