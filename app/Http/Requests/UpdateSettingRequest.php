<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateSettingRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->user()?->role === 'admin';
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'icon' => ['required', 'string'],
            'business' => ['required', 'string', 'max:255'],
            'owner' => ['required', 'string', 'max:255'],
            'sip_number' => ['required', 'string', 'max:255'],
            'address' => ['required', 'string'],
            'telephone' => ['required', 'string', 'max:255'],
        ];
    }
}
