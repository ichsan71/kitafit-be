<?php

namespace Database\Factories;

use App\Models\Expert;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Expert> */
class ExpertFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'specialization' => fake()->randomElement([
                'Fitness',
                'Nutrisi',
                'Olahraga',
                'Kesehatan Mental',
                'Fisioterapi',
                'Yoga',
                'Pilates',
            ]),
            'whatsapp_number' => '628' . fake()->numerify('##########'),
            'is_active' => true,
        ];
    }
}
