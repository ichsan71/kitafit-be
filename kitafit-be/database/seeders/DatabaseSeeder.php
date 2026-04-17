<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Category;
use App\Models\Expert;
use App\Models\Quiz;
use App\Models\QuizOption;
use App\Models\QuizQuestion;
use App\Models\User;
use App\Models\Video;
use App\Models\Wawasan;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin user
        $admin = User::factory()->admin()->create([
            'name' => 'Admin KitaFit',
            'email' => 'admin@kitafit.com',
        ]);

        // Regular users
        $users = User::factory(10)->create();

        // Categories
        $articleCategories = Category::factory(4)->create(['type' => 'article']);
        $wawasanCategories = Category::factory(4)->create(['type' => 'wawasan']);

        // Articles
        Article::factory(20)->recycle($articleCategories)->recycle($admin)->create();

        // Wawasan
        Wawasan::factory(15)->recycle($wawasanCategories)->recycle($admin)->create();

        // Videos
        Video::factory(12)->create();

        // Quizzes with questions
        Quiz::factory(5)->create()->each(function (Quiz $quiz) {
            for ($q = 1; $q <= 5; $q++) {
                $question = QuizQuestion::create([
                    'quiz_id' => $quiz->id,
                    'question' => fake()->sentence() . '?',
                    'order' => $q,
                ]);

                for ($o = 1; $o <= 4; $o++) {
                    QuizOption::create([
                        'quiz_question_id' => $question->id,
                        'option_text' => fake()->sentence(),
                        'is_correct' => $o === 1,
                    ]);
                }
            }
        });

        // Experts
        Expert::factory(6)->create();
    }
}
