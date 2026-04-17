<?php

namespace App\Http\Controllers\Api;

use App\Http\Resources\ArticleResource;
use App\Models\Article;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ArticleController extends ApiController
{
    public function index(Request $request): JsonResponse
    {
        $articles = Article::published()
            ->with(['category', 'author'])
            ->when($request->category, fn($q, $cat) => $q->whereHas('category', fn($q) => $q->where('slug', $cat)))
            ->when($request->search, fn($q, $search) => $q->where('title', 'like', "%{$search}%"))
            ->latest('published_at')
            ->paginate($request->per_page ?? 15);

        return $this->success(ArticleResource::collection($articles)->response()->getData(true));
    }

    public function show(Article $article): JsonResponse
    {
        $article->load(['category', 'author']);

        return $this->success(new ArticleResource($article));
    }
}
