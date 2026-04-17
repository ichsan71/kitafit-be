<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class QuizResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'slug' => $this->slug,
            'description' => $this->description,
            'thumbnail' => $this->thumbnail,
            'questions_count' => $this->when($this->questions_count !== null, $this->questions_count),
            'questions' => QuizQuestionResource::collection($this->whenLoaded('questions')),
            'is_favorited' => $this->when(isset($this->is_favorited), $this->is_favorited),
            'created_at' => $this->created_at,
        ];
    }
}
