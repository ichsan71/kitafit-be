<?php

namespace App\Http\Controllers\Api;

use App\Http\Resources\WawasanResource;
use App\Models\Wawasan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class WawasanController extends ApiController
{
    public function index(Request $request): JsonResponse
    {
        $wawasans = Wawasan::published()
            ->with(['category', 'author'])
            ->when($request->category, fn($q, $cat) => $q->whereHas('category', fn($q) => $q->where('slug', $cat)))
            ->when($request->search, fn($q, $search) => $q->where('title', 'like', "%{$search}%"))
            ->latest('published_at')
            ->paginate($request->per_page ?? 15);

        return $this->success(WawasanResource::collection($wawasans)->response()->getData(true));
    }

    public function show(Wawasan $wawasan): JsonResponse
    {
        $wawasan->load(['category', 'author']);

        return $this->success(new WawasanResource($wawasan));
    }
}
