<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\SubmitQuizRequest;
use App\Http\Resources\QuizAttemptResource;
use App\Http\Resources\QuizResource;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\QuizOption;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class QuizController extends ApiController
{
    public function index(Request $request): JsonResponse
    {
        $quizzes = Quiz::published()
            ->withCount('questions')
            ->when($request->search, fn($q, $search) => $q->where('title', 'like', "%{$search}%"))
            ->latest()
            ->paginate($request->per_page ?? 15);

        return $this->success(QuizResource::collection($quizzes)->response()->getData(true));
    }

    public function show(Quiz $quiz): JsonResponse
    {
        $quiz->load(['questions.options']);

        return $this->success(new QuizResource($quiz));
    }

    public function submit(SubmitQuizRequest $request, Quiz $quiz): JsonResponse
    {
        $user = $request->user();

        return DB::transaction(function () use ($request, $quiz, $user) {
            $attempt = QuizAttempt::create([
                'user_id' => $user->id,
                'quiz_id' => $quiz->id,
                'total_questions' => $quiz->questions()->count(),
            ]);

            $score = 0;

            foreach ($request->answers as $answer) {
                $option = QuizOption::findOrFail($answer['option_id']);
                $isCorrect = $option->is_correct;

                if ($isCorrect) {
                    $score++;
                }

                $attempt->answers()->create([
                    'quiz_question_id' => $answer['question_id'],
                    'quiz_option_id' => $answer['option_id'],
                    'is_correct' => $isCorrect,
                ]);
            }

            $attempt->update([
                'score' => $score,
                'completed_at' => now(),
            ]);

            return $this->success(new QuizAttemptResource($attempt->load('quiz')), 'Quiz submitted');
        });
    }

    public function history(Request $request): JsonResponse
    {
        $attempts = QuizAttempt::where('user_id', $request->user()->id)
            ->with('quiz')
            ->latest()
            ->paginate($request->per_page ?? 15);

        return $this->success(QuizAttemptResource::collection($attempts)->response()->getData(true));
    }
}
