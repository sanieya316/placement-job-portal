<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CandidateSearchRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->isEmployer() && $this->user()->company()->exists();
    }

    public function rules(): array
    {
        return [
            'skills' => ['nullable', 'array', 'max:10'],
            'skills.*' => ['string', 'max:50'],
            'city' => ['nullable', 'string', 'max:100'],
            'min_experience' => ['nullable', 'integer', 'min:0', 'max:60'],
            'q' => ['nullable', 'string', 'max:100'],
        ];
    }
}
