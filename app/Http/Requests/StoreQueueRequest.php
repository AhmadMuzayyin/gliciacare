<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreQueueRequest extends FormRequest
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
            'registration_code' => ['required', 'string', 'max:255', 'unique:queues,registration_code'],
            'patien_id' => ['required', 'exists:patiens,id'],
            'scheduled_at' => ['required', 'date'],
            'queue_number' => ['required', 'integer', 'min:1'],
            'status' => ['required', Rule::in(['waiting', 'in_progress', 'completed'])],
        ];
    }
}
