<?php

namespace App\Http\Controllers\Api;

use App\Http\Resources\VideoResource;
use App\Models\Video;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class VideoController extends ApiController
{
    public function index(Request $request): JsonResponse
    {
        $videos = Video::published()
            ->when($request->search, fn($q, $search) => $q->where('title', 'like', "%{$search}%"))
            ->latest('published_at')
            ->paginate($request->per_page ?? 15);

        return $this->success(VideoResource::collection($videos)->response()->getData(true));
    }

    public function show(Video $video): JsonResponse
    {
        return $this->success(new VideoResource($video));
    }
}
