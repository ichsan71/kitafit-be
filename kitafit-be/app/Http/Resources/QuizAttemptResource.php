<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class QuizAttemptResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'quiz' => new QuizResource($this->whenLoaded('quiz')),
            'score' => $this->score,
            'total_questions' => $this->total_questions,
            'completed_at' => $this->completed_at,
            'created_at' => $this->created_at,
        ];
    }
}
