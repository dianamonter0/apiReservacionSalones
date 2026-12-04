<?php

namespace App\Http\Controllers;

use App\Http\Requests\ReservacionRequest;
use App\Http\Resources\ReservacionCollection;
use App\Http\Resources\ReservacionResource;
use App\Http\Responses\ApiResponse;
use App\Models\Reservacion;
use Exception;
use Illuminate\Support\Facades\Log;

class ReservacionController extends Controller
{
    public function index()
    {
        try {
            $reservaciones = new ReservacionCollection(
                Reservacion::with(['cliente', 'salones'])
                    ->orderBy('fecha_evento', 'desc')
                    ->paginate(15)
            );
            return ApiResponse::success('Listado de reservaciones', 200, $reservaciones);
        } catch (Exception $e) {
            Log::error('Error al listar reservaciones', ['exception' => $e]);
            return ApiResponse::error('No se pudo obtener el listado de reservaciones', 500);
        }
    }

    public function store(ReservacionRequest $request)
    {
        try {
            $reservacion = Reservacion::create($request->validated())->refresh();
            $reservacion->load(['cliente', 'salones']);
            return ApiResponse::success('Reservación creada correctamente', 201, new ReservacionResource($reservacion));
        } catch (Exception $e) {
            Log::error('Error al crear reservación', ['exception' => $e]);
            return ApiResponse::error('No se pudo crear la reservación', 500);
        }
    }

    public function show(Reservacion $reservacion)
    {
        try {
            $reservacion->load(['cliente', 'salones']);
            return ApiResponse::success('Información de la reservación', 200, new ReservacionResource($reservacion));
        } catch (Exception $e) {
            Log::error('Error al consultar reservación', ['exception' => $e]);
            return ApiResponse::error('No se pudo obtener la reservación', 500);
        }
    }

    public function update(ReservacionRequest $request, Reservacion $reservacion)
    {
        try {
            $reservacion->update($request->validated());
            $reservacion->refresh()->load(['cliente', 'salones']);
            return ApiResponse::success('Reservación actualizada correctamente', 200, new ReservacionResource($reservacion));
        } catch (Exception $e) {
            Log::error('Error al actualizar reservación', ['exception' => $e]);
            return ApiResponse::error('No se pudo actualizar la reservación', 500);
        }
    }

    public function destroy(Reservacion $reservacion)
    {
        try {
            $reservacion->delete();
            return ApiResponse::success('Reservación eliminada correctamente', 200);
        } catch (Exception $e) {
            Log::error('Error al eliminar reservación', ['exception' => $e]);
            return ApiResponse::error('No se pudo eliminar la reservación', 500);
        }
    }
}
