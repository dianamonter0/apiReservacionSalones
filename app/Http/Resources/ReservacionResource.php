<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ReservacionResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'cliente_id' => $this->cliente_id,
            'cliente' => new ClienteResource($this->whenLoaded('cliente')),
            'fecha_reservacion' => $this->fecha_reservacion,
            'fecha_evento' => $this->fecha_evento,
            'hora_inicio' => $this->hora_inicio,
            'hora_fin' => $this->hora_fin,
            'estado' => $this->estado,
            'observaciones' => $this->observaciones,
            'salones' => $this->whenLoaded('salones', function () {
                return $this->salones->map(fn ($salon) => [
                    'id' => $salon->id,
                    'nombre_salon' => $salon->nombre_salon,
                    'capacidad' => $salon->capacidad,
                    'precio' => $salon->pivot->precio,
                    'cantidad_horas' => $salon->pivot->cantidad_horas,
                ]);
            }),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
