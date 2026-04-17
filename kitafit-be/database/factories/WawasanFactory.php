<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\User;
use App\Models\Wawasan;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/** @extends Factory<Wawasan> */
class WawasanFactory extends Factory
{
    public function definition(): array
    {
        $title = fake()->sentence();

        return [
            'title' => $title,
            'slug' => Str::slug($title) . '-' . fake()->unique()->randomNumber(5),
            'excerpt' => fake()->paragraph(),
            'content' => fake()->paragraphs(5, true),
            'category_id' => Category::factory()->state(['type' => 'wawasan']),
            'author_id' => User::factory(),
            'is_published' => true,
            'published_at' => fake()->dateTimeBetween('-1 year'),
        ];
    }
}
