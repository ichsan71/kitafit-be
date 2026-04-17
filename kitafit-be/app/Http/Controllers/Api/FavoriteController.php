<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\ToggleFavoriteRequest;
use App\Http\Resources\FavoriteResource;
use App\Models\Favorite;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class FavoriteController extends ApiController
{
    public function index(Request $request): JsonResponse
    {
        $favorites = Favorite::where('user_id', $request->user()->id)
            ->with('favoritable')
            ->when($request->type, function ($q, $type) {
                $class = match ($type) {
                    'article' => \App\Models\Article::class,
                    'wawasan' => \App\Models\Wawasan::class,
                    'video' => \App\Models\Video::class,
                    'quiz' => \App\Models\Quiz::class,
                    default => null,
                };

                return $class ? $q->where('favoritable_type', $class) : $q;
            })
            ->latest()
            ->paginate($request->per_page ?? 15);

        return $this->success(FavoriteResource::collection($favorites)->response()->getData(true));
    }

    public function toggle(ToggleFavoriteRequest $request): JsonResponse
    {
        $user = $request->user();
        $favoritableClass = $request->getFavoritableClass();

        // Verify the model exists
        $favoritableClass::findOrFail($request->favoritable_id);

        $favorite = Favorite::where([
            'user_id' => $user->id,
            'favoritable_type' => $favoritableClass,
            'favoritable_id' => $request->favoritable_id,
        ])->first();

        if ($favorite) {
            $favorite->delete();

            return $this->success(['is_favorited' => false], 'Removed from favorites');
        }

        Favorite::create([
            'user_id' => $user->id,
            'favoritable_type' => $favoritableClass,
            'favoritable_id' => $request->favoritable_id,
        ]);

        return $this->success(['is_favorited' => true], 'Added to favorites', 201);
    }
}
