<?php

namespace App\Http\Controllers\Api;

use App\Http\Resources\ExpertResource;
use App\Models\Expert;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ExpertController extends ApiController
{
    public function index(Request $request): JsonResponse
    {
        $experts = Expert::active()
            ->when($request->search, fn($q, $search) => $q->where('name', 'like', "%{$search}%"))
            ->latest()
            ->paginate($request->per_page ?? 15);

        return $this->success(ExpertResource::collection($experts)->response()->getData(true));
    }

    public function show(Expert $expert): JsonResponse
    {
        return $this->success(new ExpertResource($expert));
    }
}
