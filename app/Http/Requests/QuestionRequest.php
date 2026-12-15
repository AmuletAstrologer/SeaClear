<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class QuestionRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'question' => 'required|string|max:200',
            'description' => 'required|string|max:2500',
        ];
    }

    public function messages(): array
    {
        return [
            'question.required' => 'You need to add a question.',
            'question.max' => 'Your question cannot exceed 255 characters.',
            'description.required' => 'You need to describe this showcase.',
            'description.max' => 'Description cannot exceed 2000 characters.',
        ];
    }
}
