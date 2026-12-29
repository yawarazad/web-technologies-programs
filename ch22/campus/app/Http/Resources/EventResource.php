<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class EventResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'category' => $this->category,
            'venue' => $this->venue,
            'startsAt' => $this->starts_at->format('Y-m-d\TH:i:s\Z'),
            'capacity' => $this->capacity,
            'registered' => $this->students_count,
            'status' => $this->status,
        ];
    }
}
