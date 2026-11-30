<?php

namespace Database\Factories;

use App\Models\Conference;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Conference> */
class ConferenceFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => $this->faker->sentence(3),
            'description' => $this->faker->paragraph(),
            'lecturers' => $this->faker->name(),
            'date' => now()->addWeek()->toDateString(),
            'time' => '10:00',
            'address' => $this->faker->streetAddress(),
        ];
    }
}
