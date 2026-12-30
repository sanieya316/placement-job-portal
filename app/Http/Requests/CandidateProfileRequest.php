<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CandidateProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->isCandidate();
    }

    public function rules(): array
    {
        return [
            'is_public' => ['sometimes', 'boolean'],
            'city' => ['nullable', 'string', 'max:100'],
            'experience_years' => ['sometimes', 'integer', 'min:0', 'max:60'],
            'headline' => ['nullable', 'string', 'max:255'],
            'bio' => ['nullable', 'string', 'max:5000'],
            'education' => ['nullable', 'array', 'max:20'],
            'education.*' => ['string', 'max:255'],
            'experience' => ['nullable', 'array', 'max:20'],
            'experience.*' => ['string', 'max:255'],
            'skills' => ['nullable', 'array', 'max:30'],
            'skills.*' => ['string', 'max:50'],
        ];
    }
}
