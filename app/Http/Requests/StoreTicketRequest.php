<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTicketRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title'       => 'required|string|max:255',
            'description' => 'required|string',
            'priority'    => 'required|in:low,medium,high,critical',
        ];
    }

    public function messages(): array
    {
        return [
            'title.required'       => 'El título es obligatorio',
            'description.required' => 'La descripción es obligatoria',
            'priority.required'    => 'La prioridad es obligatoria',
            'priority.in'          => 'La prioridad debe ser: low, medium, high o critical',
        ];
    }
}
