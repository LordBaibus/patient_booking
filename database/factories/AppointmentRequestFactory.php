<?php

namespace Database\Factories;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\AppointmentRequest>
 */
class AppointmentRequestFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $startDateTime = $this->faker->dateTimeBetween('now', '+7 days');
        $endDateTime = (clone $startDateTime)->modify('+1 hour');

        return [
            'date' => $startDateTime->format('Y-m-d'),
            'start' => $startDateTime->format('H:i'),
            'end' => $endDateTime->format('H:i'),
            'status' =>$this->faker->randomElement(['pending', 'approved', 'rejected']),
            'reason' => $this->faker->optional()->realText(48),
        ];
    }

}
