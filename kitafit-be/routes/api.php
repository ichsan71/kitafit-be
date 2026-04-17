<?php

use App\Http\Controllers\Api\ArticleController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ExpertController;
use App\Http\Controllers\Api\FavoriteController;
use App\Http\Controllers\Api\LiteracyScheduleController;
use App\Http\Controllers\Api\QuizController;
use App\Http\Controllers\Api\VideoController;
use App\Http\Controllers\Api\WawasanController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

Route::prefix('v1')->group(function () {
    // Auth
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login', [AuthController::class, 'login']);

    // Public content
    Route::get('articles', [ArticleController::class, 'index'])->name('articles.index');
    Route::get('articles/{article:slug}', [ArticleController::class, 'show'])->name('articles.show');

    Route::get('wawasan', [WawasanController::class, 'index'])->name('wawasan.index');
    Route::get('wawasan/{wawasan:slug}', [WawasanController::class, 'show'])->name('wawasan.show');

    Route::get('videos', [VideoController::class, 'index'])->name('videos.index');
    Route::get('videos/{video:slug}', [VideoController::class, 'show'])->name('videos.show');

    Route::get('quizzes', [QuizController::class, 'index'])->name('quizzes.index');
    Route::get('quizzes/{quiz:slug}', [QuizController::class, 'show'])->name('quizzes.show');

    Route::get('experts', [ExpertController::class, 'index'])->name('experts.index');
    Route::get('experts/{expert}', [ExpertController::class, 'show'])->name('experts.show');

    /*
    |--------------------------------------------------------------------------
    | Authenticated Routes
    |--------------------------------------------------------------------------
    */

    Route::middleware('auth:sanctum')->group(function () {
        // Auth
        Route::post('logout', [AuthController::class, 'logout']);
        Route::get('profile', [AuthController::class, 'profile']);
        Route::post('profile', [AuthController::class, 'updateProfile']);

        // Quiz submission
        Route::post('quizzes/{quiz:slug}/submit', [QuizController::class, 'submit'])->name('quizzes.submit');
        Route::get('quiz-history', [QuizController::class, 'history'])->name('quizzes.history');

        // Literacy Schedule (CRUD)
        Route::apiResource('schedules', LiteracyScheduleController::class)
            ->parameters(['schedules' => 'schedule']);

        // Favorites
        Route::get('favorites', [FavoriteController::class, 'index'])->name('favorites.index');
        Route::post('favorites/toggle', [FavoriteController::class, 'toggle'])->name('favorites.toggle');
    });
});
