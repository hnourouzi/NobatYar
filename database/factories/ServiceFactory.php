<?php

namespace Database\Factories;

use App\Models\Service;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Service>
 */
class ServiceFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $barberServices = [
            ['title' => 'Haircut', 'duration' => 30, 'price' => 25.00],
            ['title' => 'Beard Trim', 'duration' => 20, 'price' => 15.00],
            ['title' => 'Haircut & Beard', 'duration' => 45, 'price' => 35.00],
            ['title' => 'Hair Wash', 'duration' => 15, 'price' => 10.00],
            ['title' => 'Hair Coloring', 'duration' => 90, 'price' => 75.00],
        ];

        $service = fake()->randomElement($barberServices);

        return [
            'title' => $service['title'],
            'price' => $service['price'],
            'duration' => $service['duration'],
            'is_active' => true,
        ];
    }

    /**
     * Mark the service as inactive.
     */
    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => false,
        ]);
    }
}
