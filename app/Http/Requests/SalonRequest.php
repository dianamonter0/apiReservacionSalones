<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SalonRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nombre_salon' => 'required|string|min:3|max:100',
            'capacidad' => 'required|integer|min:1',
            'ubicacion' => 'required|string|min:3|max:150',
            'precio_base' => 'required|numeric|min:0',
            'estado' => 'required|in:disponible,ocupado,mantenimiento',
        ];
    }
}
