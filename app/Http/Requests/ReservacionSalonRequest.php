<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ReservacionSalonRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'salon_id' => 'required|integer|exists:salones,id',
            'precio' => 'required|numeric|min:0',
            'cantidad_horas' => 'required|integer|min:1',
        ];
    }
}
