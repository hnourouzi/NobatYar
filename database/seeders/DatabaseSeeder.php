<?php

namespace Database\Seeders;

use App\Enums\AppointmentStatus;
use App\Models\Appointment;
use App\Models\Customer;
use App\Models\Service;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(SettingsSeeder::class);

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        $services = Service::factory()->createMany([
            ['title' => 'Haircut', 'price' => 25.00, 'duration' => 30],
            ['title' => 'Beard Trim', 'price' => 15.00, 'duration' => 20],
            ['title' => 'Haircut & Beard', 'price' => 35.00, 'duration' => 45],
            ['title' => 'Hair Wash', 'price' => 10.00, 'duration' => 15],
        ]);

        $customers = Customer::factory()->count(8)->create();

        $customers->take(5)->each(function (Customer $customer) use ($services): void {
            $bookedServices = $services->random(fake()->numberBetween(1, 2));

            $totalPrice = $bookedServices->sum('price');
            $totalDuration = $bookedServices->sum('duration');

            $appointmentDate = Carbon::instance(
                fake()->dateTimeBetween('now', '+30 days')
            )->startOfDay();

            $startHour = fake()->numberBetween(9, 18);
            $startMinute = fake()->randomElement([0, 15, 30, 45]);
            $startTime = Carbon::createFromTime($startHour, $startMinute, 0);
            $endTime = $startTime->copy()->addMinutes($totalDuration);

            $appointment = Appointment::factory()->for($customer)->create([
                'appointment_date' => $appointmentDate->toDateString(),
                'start_time' => $startTime->format('H:i:s'),
                'end_time' => $endTime->format('H:i:s'),
                'total_price' => $totalPrice,
                'total_duration' => $totalDuration,
                'status' => fake()->randomElement([
                    AppointmentStatus::Pending,
                    AppointmentStatus::Confirmed,
                    AppointmentStatus::Completed,
                ]),
            ]);

            foreach ($bookedServices as $service) {
                $appointment->services()->attach($service->id, [
                    'price' => $service->price,
                    'duration' => $service->duration,
                ]);
            }
        });
    }
}
