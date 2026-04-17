<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class LiteracyScheduleResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'description' => $this->description,
            'scheduled_date' => $this->scheduled_date->format('Y-m-d'),
            'scheduled_time' => $this->scheduled_time,
            'is_completed' => $this->is_completed,
            'created_at' => $this->created_at,
        ];
    }
}
