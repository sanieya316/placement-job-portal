<?php

namespace App\Http\Requests;

use App\Models\Opportunity;
use Illuminate\Foundation\Http\FormRequest;

class StoreOpportunityRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('create', Opportunity::class);
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:5000'],
            'location' => ['nullable', 'string', 'max:255'],
            'status' => ['required', 'in:draft,active,closed'],
            'work_mode' => ['sometimes', 'required', 'in:remote,hybrid,onsite'],
            'city' => ['nullable', 'string', 'max:100'],
            'type' => ['sometimes', 'required', 'in:full-time,part-time,internship,contract'],
            'deadline' => ['nullable', 'date', 'after_or_equal:today'],
            'skills' => ['sometimes', 'array', 'max:15'],
            'skills.*' => ['string', 'max:50'],
        ];
    }
}
