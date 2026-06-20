<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreAnalysisRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'input_type' => ['required', Rule::in(['text', 'csv', 'demo'])],
            'feedback_text' => [
                Rule::requiredIf($this->input('input_type') === 'text'),
                'nullable',
                'string',
                'max:20000',
            ],
            'csv_file' => [
                Rule::requiredIf($this->input('input_type') === 'csv'),
                'nullable',
                'file',
                'mimes:csv,txt',
                'mimetypes:text/plain,text/csv,application/csv,application/vnd.ms-excel',
                'max:2048',
            ],
        ];
    }
}
