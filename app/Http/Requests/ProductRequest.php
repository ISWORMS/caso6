<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'            => 'required|string|max:255|min:3',
            'description'     => 'required|string|max:255|min:10',
            'type'            => 'required|string|max:255|min:3',
            'portions'        => 'required|string|max:255|min:1',
            'sales_price'    => 'required|numeric|min:0',
            'recipe_id'       => 'required'
        ];
    }

    public function messages()
    {
        return [
            'name.required'             => 'El nombre es obligatorio.',
            'name.string'               => 'El nombre debe ser una cadena de texto.',
            'name.max'                  => 'El nombre no debe exceder 255 caracteres.',
            'name.min'                  => 'El nombre debe tener al menos 3 caracteres.',
            'description.required'      => 'La descripción es obligatoria.',
            'description.string'        => 'La descripción debe ser una cadena de texto.',
            'description.max'           => 'La descripción no debe exceder 255 caracteres.',
            'description.min'           => 'La descripción debe tener al menos 10 caracteres.',
            'type.required'             => 'El tipo es obligatorio.',
            'type.string'               => 'El tipo debe ser una cadena de texto.',
            'type.max'                  => 'El tipo no debe exceder 255 caracteres.',
            'type.min'                  => 'El tipo debe tener al menos 3 caracteres.',
            'portions.required'         => 'Las porciones son obligatorias.',
            'portions.string'           => 'Las porciones deben ser una cadena de texto.',
            'portions.max'              => 'Las porciones no deben exceder 255 caracteres.',
            'portions.min'              => 'Las porciones deben tener al menos 1 carácter.',
            'sales_price.required'      => 'El precio de venta es obligatorio.',
            'sales_price.numeric'       => 'El precio de venta debe ser un número.',
            'sales_price.min'           => 'El precio de venta no puede ser negativo.',
            'recipe_id.required'        => 'La receta es obligatoria.'
        ];
    }
}
