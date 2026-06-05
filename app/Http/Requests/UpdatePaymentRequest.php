<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePaymentRequest extends FormRequest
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
            'visit_id' => ['required', 'exists:visits,id'],
            'cost_total' => ['required', 'integer', 'min:0'],
            'payment_amount' => ['required', 'integer', 'min:0'],
            'return_amount' => ['required', 'integer', 'min:0'],
            'payment_method' => ['required', Rule::in(['cash', 'card', 'insurance'])],
            'status' => ['required', Rule::in(['pending', 'paid', 'failed'])],
        ];
    }
}
