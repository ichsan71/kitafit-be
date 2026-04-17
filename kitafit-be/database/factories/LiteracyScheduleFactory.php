<?php

namespace Database\Factories;

use App\Models\LiteracySchedule;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<LiteracySchedule> */
class LiteracyScheduleFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'title' => fake()->sentence(3),
            'description' => fake()->paragraph(),
            'scheduled_date' => fake()->dateTimeBetween('now', '+1 month'),
            'scheduled_time' => fake()->time('H:i'),
            'is_completed' => false,
        ];
    }
}
