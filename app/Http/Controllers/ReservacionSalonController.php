<?php

namespace App\Http\Controllers;

use App\Http\Requests\ReservacionSalonRequest;
use App\Http\Resources\ReservacionSalonResource;
use App\Http\Responses\ApiResponse;
use App\Models\Reservacion;
use App\Models\ReservacionSalon;
use App\Models\Salon;
use Exception;
use Illuminate\Support\Facades\Log;

class ReservacionSalonController extends Controller
{
    public function index(Reservacion $reservacion)
    {
        try {
            $detalles = ReservacionSalon::with('salon')
                ->where('reservacion_id', $reservacion->id)
                ->get();
            return ApiResponse::success('Salones de la reservación', 200, [
                'reservacion_id' => $reservacion->id,
                'items' => ReservacionSalonResource::collection($detalles),
            ]);
        } catch (Exception $e) {
            Log::error('Error al listar salones de la reservación', ['exception' => $e]);
            return ApiResponse::error('No se pudo obtener los salones de la reservación', 500);
        }
    }

    public function store(ReservacionSalonRequest $request, Reservacion $reservacion)
    {
        try {
            $datos = $request->validated();

            $existe = ReservacionSalon::where('reservacion_id', $reservacion->id)
                ->where('salon_id', $datos['salon_id'])
                ->exists();
            if ($existe) {
                return ApiResponse::error('Ese salón ya está asignado a la reservación', 409);
            }

            $detalle = ReservacionSalon::create([
                'reservacion_id' => $reservacion->id,
                'salon_id' => $datos['salon_id'],
                'precio' => $datos['precio'],
                'cantidad_horas' => $datos['cantidad_horas'],
            ])->refresh();

            $detalle->load('salon');
            return ApiResponse::success('Salón asignado a la reservación', 201, new ReservacionSalonResource($detalle));
        } catch (Exception $e) {
            Log::error('Error al asignar salón a la reservación', ['exception' => $e]);
            return ApiResponse::error('No se pudo asignar el salón a la reservación', 500);
        }
    }

    public function destroy(Reservacion $reservacion, Salon $salon)
    {
        try {
            $detalle = ReservacionSalon::where('reservacion_id', $reservacion->id)
                ->where('salon_id', $salon->id)
                ->first();

            if (! $detalle) {
                return ApiResponse::error('El salón no está asignado a esta reservación', 404);
            }

            $detalle->delete();
            return ApiResponse::success('Salón removido de la reservación', 200);
        } catch (Exception $e) {
            Log::error('Error al quitar salón de la reservación', ['exception' => $e]);
            return ApiResponse::error('No se pudo quitar el salón de la reservación', 500);
        }
    }
}
