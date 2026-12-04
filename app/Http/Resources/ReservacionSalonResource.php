<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ReservacionSalonResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'reservacion_id' => $this->reservacion_id,
            'salon_id' => $this->salon_id,
            'precio' => $this->precio,
            'cantidad_horas' => $this->cantidad_horas,
            'salon' => new SalonResource($this->whenLoaded('salon')),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
