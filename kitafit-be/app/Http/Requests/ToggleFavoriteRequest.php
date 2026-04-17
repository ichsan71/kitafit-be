<?php

namespace App\Http\Requests;

use App\Models\Article;
use App\Models\Quiz;
use App\Models\Video;
use App\Models\Wawasan;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ToggleFavoriteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'favoritable_type' => ['required', 'string', Rule::in(['article', 'wawasan', 'video', 'quiz'])],
            'favoritable_id' => ['required', 'integer'],
        ];
    }

    public function getFavoritableClass(): string
    {
        return match ($this->favoritable_type) {
            'article' => Article::class,
            'wawasan' => Wawasan::class,
            'video' => Video::class,
            'quiz' => Quiz::class,
        };
    }
}
