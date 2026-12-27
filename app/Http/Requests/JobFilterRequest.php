<?php

namespace App\Http\Requests;

use App\Models\Opportunity;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class JobFilterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'q' => ['nullable', 'string', 'max:100'],
            'work_mode' => ['nullable', Rule::in(Opportunity::WORK_MODES)],
            'city' => ['nullable', 'string', 'max:100'],
            'type' => ['nullable', Rule::in(Opportunity::TYPES)],
        ];
    }
}
