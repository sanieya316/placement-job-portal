<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CandidateProfileResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'headline' => $this->headline,
            'bio' => $this->bio,
            'education' => $this->education ?? [],
            'experience' => $this->experience ?? [],
            'skills' => $this->whenLoaded('skills', fn () => $this->skills->pluck('name')),
        ];
    }
}
