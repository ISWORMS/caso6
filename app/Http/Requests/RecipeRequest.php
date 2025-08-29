<?php


namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RecipeRequest extends FormRequest
{

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'description' => 'required|string|max:255|min:10',
            'categories' => 'required|string|max:255|min:3',
            'unit_measurement' => 'required|string|max:255|min:1'
        ];
    }

    public function messages()
    {
        return [
            'name.required' => 'El nombre es obligatorio.',
            'name.string' => 'El nombre debe ser una cadena de texto.',
            'name.max' => 'El nombre no debe exceder 255 caracteres.',
            'name.min' => 'El nombre debe tener al menos 3 caracteres.',
            'description.required' => 'La descripción es obligatoria.',
            'description.string' => 'La descripción debe ser una cadena de texto.',
            'description.max' => 'La descripción no debe exceder 255 caracteres.',
            'description.min' => 'La descripción debe tener al menos 10 caracteres.',
            'categories.required' => 'Las categorías son obligatorias.',
            'categories.string' => 'Las categorías deben ser una cadena de texto.',
            'categories.max' => 'Las categorías no deben exceder 255 caracteres.',
            'categories.min' => 'Las categorías deben tener al menos 3 caracteres.',
            'unit_measurement.required' => 'La unidad de medida es obligatoria.',
            'unit_measurement.string' => 'La unidad de medida debe ser una cadena de texto.',
            'unit_measurement.max' => 'La unidad de medida no debe exceder 255 caracteres.',
            'unit_measurement.min' => 'La unidad de medida debe tener al menos 1 carácter.'
        ];
    }
}