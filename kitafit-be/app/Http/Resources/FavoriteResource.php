<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class FavoriteResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'favoritable_type' => class_basename($this->favoritable_type),
            'favoritable' => $this->whenLoaded('favoritable', function () {
                return match ($this->favoritable_type) {
                    \App\Models\Article::class => new ArticleResource($this->favoritable),
                    \App\Models\Wawasan::class => new WawasanResource($this->favoritable),
                    \App\Models\Video::class => new VideoResource($this->favoritable),
                    \App\Models\Quiz::class => new QuizResource($this->favoritable),
                    default => null,
                };
            }),
            'created_at' => $this->created_at,
        ];
    }
}
