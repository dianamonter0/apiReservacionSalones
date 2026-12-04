<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ReservacionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'cliente_id' => 'required|integer|exists:clientes,id',
            'fecha_reservacion' => 'required|date_format:Y-m-d',
            'fecha_evento' => 'required|date_format:Y-m-d|after_or_equal:fecha_reservacion',
            'hora_inicio' => 'required|date_format:H:i',
            'hora_fin' => 'required|date_format:H:i|after:hora_inicio',
            'estado' => 'required|in:pendiente,confirmada,cancelada,finalizada',
            'observaciones' => 'nullable|string',
        ];
    }
}
