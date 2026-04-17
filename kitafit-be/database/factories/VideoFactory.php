<?php

namespace Database\Factories;

use App\Models\Video;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/** @extends Factory<Video> */
class VideoFactory extends Factory
{
    public function definition(): array
    {
        $title = fake()->sentence();

        return [
            'title' => $title,
            'slug' => Str::slug($title) . '-' . fake()->unique()->randomNumber(5),
            'description' => fake()->paragraph(),
            'video_url' => 'https://www.youtube.com/watch?v=' . Str::random(11),
            'duration' => fake()->numberBetween(60, 3600),
            'is_published' => true,
            'published_at' => fake()->dateTimeBetween('-1 year'),
        ];
    }
}
