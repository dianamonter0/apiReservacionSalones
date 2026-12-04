<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ClienteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nombre' => 'required|string|min:2|max:100',
            'apellido' => 'required|string|min:2|max:100',
            'correo' => [
                'required',
                'email',
                'max:150',
                Rule::unique('clientes', 'correo')->ignore($this->route('cliente')),
            ],
            'telefono' => 'required|string|max:20',
            'direccion' => 'nullable|string|max:200',
        ];
    }
}
