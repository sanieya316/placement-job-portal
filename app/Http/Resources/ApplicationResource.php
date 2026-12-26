<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ApplicationResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'status' => $this->status,
            'opportunity' => new OpportunityResource($this->whenLoaded('opportunity')),
            // Name only: no email or other private data
            'candidate' => $this->whenLoaded('candidate', fn () => [
                'id' => $this->candidate->id,
                'name' => $this->candidate->name,
            ]),
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
