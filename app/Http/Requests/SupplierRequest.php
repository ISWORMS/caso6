<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SupplierRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'identification_card' =>['required', 'string', 'min:8', 'max:20', Rule::unique('suppliers')->ignore($this->supplier)],
            'telephone' => ['required', 'string', 'min:7',' max:15', Rule::unique('suppliers')->ignore($this->supplier)],
            'date_birth' => 'required|date',
            'gender' => 'required|string|max:45',
            'age' => 'required|min:1',
            'email' => ['required', 'string', 'min:15', 'max:255', Rule::unique('suppliers')->ignore($this->supplier)],
            'marital_status' => 'nullable|string|max:50',
            'address' => 'required|string|max:255|min:10'
        ];
    }

    public function messages()
    {
        return [
            'name.required' => 'El nombre es obligatorio.',
            'identification_card.required' => 'La tarjeta de identificación es obligatoria.',
            'identification_card.string' => 'La tarjeta de identificación debe ser una cadena de texto.',
            'identification_card.unique' => 'La tarjeta de identificación ya está en uso.',
            'identification_card.min' => 'La tarjeta de identificación debe tener al menos 8 caracteres.',
            'identification_card.max' => 'La tarjeta de identificación no puede exceder los 20 caracteres.',
            'telephone.required' => 'El teléfono es obligatorio.',
            'telephone.max' => 'El teléfono no puede exceder los 20 caracteres.',
            'telephone.min' => 'El teléfono debe tener al menos 7 caracteres.',
            'date_birth.required' => 'La fecha de nacimiento es obligatoria.',
            'date_birth.date' => 'La fecha de nacimiento debe ser una fecha válida.',
            'age.required' => 'La edad es obligatoria.',
            'email.required' => 'El correo electrónico es obligatorio.',
            'email.unique' => 'El correo electrónico ya está en uso.',
            'email.min' => 'El correo electrónico debe tener al menos 15 caracteres.',
            'email.max' => 'El correo electrónico no puede exceder los 255 caracteres.',
            'marital_status.string' => 'El estado civil debe ser una cadena de texto.',
            'marital_status.max' => 'El estado civil no puede exceder los 50 caracteres.',
            'address.required' => 'La dirección es obligatoria.',
        ];
    }
}