<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdatePatienRequest extends FormRequest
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
            'rm' => ['required', 'string', 'max:255', Rule::unique('patiens', 'rm')->ignore($this->route('patien'))],
            'fullname' => ['required', 'string', 'max:255'],
            'date_of_birth' => ['required', 'date'],
            'gender' => ['required', Rule::in(['L', 'P'])],
            'telephone' => ['nullable', 'string', 'max:255'],
            'age' => ['required', 'integer', 'min:0'],
            'visits_count' => ['nullable', 'integer', 'min:0'],
        ];
    }
}
