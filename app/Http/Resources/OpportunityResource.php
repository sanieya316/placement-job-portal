<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OpportunityResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'description' => $this->description,
            'location' => $this->location,
            'status' => $this->status,
            'work_mode' => $this->work_mode,
            'city' => $this->city,
            'type' => $this->type,
            'deadline' => $this->deadline?->toDateString(),
            'days_left' => $this->deadline ? (int) today()->diffInDays($this->deadline) : null,
            'skills' => $this->whenLoaded('skills', fn () => $this->skills->pluck('name')),
            'company' => new CompanyResource($this->whenLoaded('company')),
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
