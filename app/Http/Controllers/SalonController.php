<?php

namespace App\Http\Controllers;

use App\Http\Requests\SalonRequest;
use App\Http\Resources\SalonCollection;
use App\Http\Resources\SalonResource;
use App\Http\Responses\ApiResponse;
use App\Models\Salon;
use Exception;
use Illuminate\Support\Facades\Log;

class SalonController extends Controller
{
    public function index()
    {
        try {
            $salones = new SalonCollection(Salon::orderBy('nombre_salon')->paginate(15));
            return ApiResponse::success('Listado de salones', 200, $salones);
        } catch (Exception $e) {
            Log::error('Error al listar salones', ['exception' => $e]);
            return ApiResponse::error('No se pudo obtener el listado de salones', 500);
        }
    }

    public function store(SalonRequest $request)
    {
        try {
            $salon = Salon::create($request->validated())->refresh();
            return ApiResponse::success('Salón creado correctamente', 201, new SalonResource($salon));
        } catch (Exception $e) {
            Log::error('Error al crear salón', ['exception' => $e]);
            return ApiResponse::error('No se pudo crear el salón', 500);
        }
    }

    public function show(Salon $salon)
    {
        try {
            return ApiResponse::success('Información del salón', 200, new SalonResource($salon));
        } catch (Exception $e) {
            Log::error('Error al consultar salón', ['exception' => $e]);
            return ApiResponse::error('No se pudo obtener el salón', 500);
        }
    }

    public function update(SalonRequest $request, Salon $salon)
    {
        try {
            $salon->update($request->validated());
            return ApiResponse::success('Salón actualizado correctamente', 200, new SalonResource($salon->refresh()));
        } catch (Exception $e) {
            Log::error('Error al actualizar salón', ['exception' => $e]);
            return ApiResponse::error('No se pudo actualizar el salón', 500);
        }
    }

    public function destroy(Salon $salon)
    {
        try {
            if ($salon->reservaciones()->exists()) {
                return ApiResponse::error('No se puede eliminar el salón porque está asignado a una o más reservaciones', 409);
            }
            $salon->delete();
            return ApiResponse::success('Salón eliminado correctamente', 200);
        } catch (Exception $e) {
            Log::error('Error al eliminar salón', ['exception' => $e]);
            return ApiResponse::error('No se pudo eliminar el salón', 500);
        }
    }
}
