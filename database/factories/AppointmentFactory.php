<?php

namespace Database\Factories;

use App\Enums\AppointmentStatus;
use App\Models\Appointment;
use App\Models\Customer;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

/**
 * @extends Factory<Appointment>
 */
class AppointmentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $appointmentDate = Carbon::instance(
            fake()->dateTimeBetween('now', '+30 days')
        )->startOfDay();

        $slotMinutes = fake()->randomElement([0, 15, 30, 45]);
        $latestStartHour = 20;
        $startHour = fake()->numberBetween(9, $latestStartHour);
        $totalDuration = fake()->numberBetween(30, 120);

        $startTime = Carbon::createFromTime($startHour, $slotMinutes, 0);
        $endTime = $startTime->copy()->addMinutes($totalDuration);

        if ($endTime->format('H:i') > '21:00') {
            $endTime = Carbon::createFromTime(21, 0, 0);
            $totalDuration = $startTime->diffInMinutes($endTime);
        }

        return [
            'customer_id' => Customer::factory(),
            'appointment_date' => $appointmentDate->toDateString(),
            'start_time' => $startTime->format('H:i:s'),
            'end_time' => $endTime->format('H:i:s'),
            'total_price' => fake()->randomFloat(2, 20, 150),
            'total_duration' => $totalDuration,
            'status' => fake()->randomElement(AppointmentStatus::cases()),
            'notes' => fake()->optional(0.3)->sentence(),
        ];
    }

    /**
     * Set a specific appointment status.
     */
    public function status(AppointmentStatus $status): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => $status,
        ]);
    }
}
