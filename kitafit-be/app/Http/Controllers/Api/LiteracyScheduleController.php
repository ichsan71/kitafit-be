<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\StoreLiteracyScheduleRequest;
use App\Http\Requests\UpdateLiteracyScheduleRequest;
use App\Http\Resources\LiteracyScheduleResource;
use App\Models\LiteracySchedule;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class LiteracyScheduleController extends ApiController
{
    public function index(Request $request): JsonResponse
    {
        $schedules = LiteracySchedule::where('user_id', $request->user()->id)
            ->when($request->date, fn($q, $date) => $q->whereDate('scheduled_date', $date))
            ->when($request->boolean('upcoming'), fn($q) => $q->where('scheduled_date', '>=', now()->toDateString()))
            ->orderBy('scheduled_date')
            ->orderBy('scheduled_time')
            ->paginate($request->per_page ?? 15);

        return $this->success(LiteracyScheduleResource::collection($schedules)->response()->getData(true));
    }

    public function store(StoreLiteracyScheduleRequest $request): JsonResponse
    {
        $schedule = $request->user()->literacySchedules()->create($request->validated());

        return $this->success(new LiteracyScheduleResource($schedule), 'Schedule created', 201);
    }

    public function show(LiteracySchedule $schedule, Request $request): JsonResponse
    {
        if ($schedule->user_id !== $request->user()->id) {
            return $this->error('Unauthorized', 403);
        }

        return $this->success(new LiteracyScheduleResource($schedule));
    }

    public function update(UpdateLiteracyScheduleRequest $request, LiteracySchedule $schedule): JsonResponse
    {
        if ($schedule->user_id !== $request->user()->id) {
            return $this->error('Unauthorized', 403);
        }

        $schedule->update($request->validated());

        return $this->success(new LiteracyScheduleResource($schedule->fresh()), 'Schedule updated');
    }

    public function destroy(LiteracySchedule $schedule, Request $request): JsonResponse
    {
        if ($schedule->user_id !== $request->user()->id) {
            return $this->error('Unauthorized', 403);
        }

        $schedule->delete();

        return $this->success(message: 'Schedule deleted');
    }
}
