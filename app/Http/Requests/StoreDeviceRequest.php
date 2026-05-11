<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreDeviceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'          => 'required|string|max:255',
            'type'          => 'required|in:pc,laptop,mobile,tablet,other',
            'serial_number' => 'required|string|unique:devices,serial_number',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'             => 'El nombre es obligatorio',
            'type.required'             => 'El tipo es obligatorio',
            'type.in'                   => 'El tipo debe ser: pc, laptop, mobile, tablet u other',
            'serial_number.required'    => 'El número de serie es obligatorio',
            'serial_number.unique'      => 'Ya existe un dispositivo con ese número de serie',
        ];
    }
}
