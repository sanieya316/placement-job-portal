<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CandidateSearchResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        // Name and professional details only: no email or account data
        return [
            'id' => $this->id,
            'name' => $this->user->name,
            'headline' => $this->headline,
            'city' => $this->city,
            'experience_years' => $this->experience_years,
            'skills' => $this->skills->pluck('name'),
        ];
    }
}
