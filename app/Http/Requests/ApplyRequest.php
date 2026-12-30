<?php

namespace App\Http\Requests;

use App\Models\Application;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class ApplyRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('create', Application::class);
    }

    public function rules(): array
    {
        return [
            'cover_letter' => ['required', 'string', 'min:20', 'max:5000'],
            'resume' => ['nullable', 'file', 'mimes:pdf,docx', 'extensions:pdf,docx', 'max:5120'],
        ];
    }

    // Closed, expired and duplicate applications are rejected on the server
    public function after(): array
    {
        return [function (Validator $validator) {
            $job = $this->route('opportunity');

            if (! $job->isOpen()) {
                $validator->errors()->add('application', 'This opportunity is closed or expired.');
            } elseif ($job->applications()->where('candidate_id', $this->user()->id)->exists()) {
                $validator->errors()->add('application', 'You have already applied to this opportunity.');
            }
        }];
    }
}
