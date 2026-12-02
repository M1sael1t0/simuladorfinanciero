<?php

namespace App\Http\Controllers;

use App\Http\Requests\GuardarProyectoRequest;
use App\Http\Resources\ProyectoResumenResource;
use App\Http\Resources\ProyectoSimuladorResource;
use App\Models\Proyecto;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Throwable;

class SimuladorController extends Controller
{
    public function index(Request $request): View
    {
        $proyectos = $request->user()?->proyectos()->latest('updated_at')->get() ?? collect();

        return view('simulador', compact('proyectos'));
    }

    /**
     * Listado de los proyectos del usuario para el modal "Mis Proyectos".
     */
    public function listarProyectos(Request $request): AnonymousResourceCollection
    {
        return ProyectoResumenResource::collection(
            $request->user()->proyectos()->latest('updated_at')->latest('id')->get()
        );
    }

    /**
     * Proyecto completo en el formato de SimuladorData para cargarlo en el simulador.
     */
    public function mostrarProyecto(Request $request, int $proyecto): ProyectoSimuladorResource
    {
        $proyecto = $request->user()->proyectos()
            ->with(['activos', 'productos'])
            ->findOrFail($proyecto);

        return new ProyectoSimuladorResource($proyecto);
    }

    /**
     * Manda un proyecto del usuario a la papelera (soft delete). Sus activos y productos
     * se conservan para poder restaurarlo completo.
     */
    public function eliminarProyecto(Request $request, int $proyecto): JsonResponse
    {
        $proyecto = $request->user()->proyectos()->findOrFail($proyecto);
        $nombre = $proyecto->nombre_empresa;

        $proyecto->delete();

        return response()->json([
            'success' => true,
            'message' => "Proyecto \"{$nombre}\" enviado a la papelera.",
            'total' => $request->user()->proyectos()->count(),
        ]);
    }

    /**
     * Proyectos eliminados del usuario, del más reciente al más antiguo.
     */
    public function listarPapelera(Request $request): AnonymousResourceCollection
    {
        return ProyectoResumenResource::collection(
            $request->user()->proyectos()->onlyTrashed()->latest('deleted_at')->latest('id')->get()
        );
    }

    /**
     * Saca un proyecto de la papelera.
     */
    public function restaurarProyecto(Request $request, int $proyecto): JsonResponse
    {
        $proyecto = $request->user()->proyectos()->onlyTrashed()->findOrFail($proyecto);

        $proyecto->restore();

        return response()->json([
            'success' => true,
            'message' => "Proyecto \"{$proyecto->nombre_empresa}\" recuperado.",
            'total' => $request->user()->proyectos()->count(),
            'proyecto' => new ProyectoResumenResource($proyecto),
        ]);
    }

    /**
     * Borra para siempre un proyecto que ya está en la papelera, junto con sus activos y
     * productos (cascada de la BD). Los proyectos activos deben pasar antes por la papelera.
     */
    public function eliminarDefinitivamente(Request $request, int $proyecto): JsonResponse
    {
        $proyecto = $request->user()->proyectos()->onlyTrashed()->findOrFail($proyecto);
        $nombre = $proyecto->nombre_empresa;

        $proyecto->forceDelete();

        return response()->json([
            'success' => true,
            'message' => "Proyecto \"{$nombre}\" eliminado definitivamente.",
            'papelera' => $request->user()->proyectos()->onlyTrashed()->count(),
        ]);
    }

    /**
     * Guarda (o actualiza) la evaluación completa: datos generales en proyectos,
     * partidas de inversión en proyecto_activos y catálogo en proyecto_productos.
     */
    public function guardarProyecto(GuardarProyectoRequest $request): JsonResponse
    {
        try {
            $proyecto = DB::transaction(function () use ($request): Proyecto {
                $proyecto = Proyecto::updateOrCreate(
                    [
                        'id' => $request->input('proyecto_id'),
                        'user_id' => $request->user()->id,
                    ],
                    [
                        ...$request->atributosProyecto(),
                        'datos_simulador' => $request->all(),
                    ]
                );

                $proyecto->activos()->delete();
                $proyecto->activos()->createMany($request->partidasActivo());

                $proyecto->productos()->delete();
                $proyecto->productos()->createMany($request->productosCatalogo());

                return $proyecto;
            });

            return response()->json([
                'success' => true,
                'message' => 'Evaluación financiera guardada en MySQL correctamente.',
                'proyecto_id' => $proyecto->id,
            ]);
        } catch (Throwable $e) {
            report($e);

            return response()->json([
                'success' => false,
                'error' => 'Error al guardar en BD. Intenta de nuevo más tarde.',
            ], 500);
        }
    }
}
