<?php

namespace App\Http\Controllers;

use App\Models\ContactoSolicitado;
use App\Models\Empresa;
use App\Models\Persona;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class ContactoSolicitadoController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = ContactoSolicitado::with(['empresa', 'persona'])
            ->orderByDesc('created_at');

        if ($request->filled('estado')) {
            $query->where('estado', $request->estado);
        }

        if ($request->filled('empresa_id')) {
            $query->where('empresa_id', $request->empresa_id);
        }

        if ($request->filled('persona_id')) {
            $query->where('persona_id', $request->persona_id);
        }

        $contactos = $query->get();

        return $this->successResponse($contactos, 'Listado de contactos solicitados obtenido correctamente.');
    }

    public function store(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'empresa_id' => ['required', 'uuid', 'exists:empresas,id'],
                'persona_id' => ['required', 'uuid', 'exists:personas,id'],
                'notas_admin' => ['nullable', 'string'],
            ]);

            $empresa = Empresa::find($validated['empresa_id']);
            $persona = Persona::find($validated['persona_id']);

            if (!$empresa->activo || !$empresa->validado) {
                return $this->errorResponse('La empresa debe estar activa y validada para solicitar contacto.', 400);
            }

            if (!$persona->activo || !$persona->validado) {
                return $this->errorResponse('La persona debe estar activa y validada para ser contactada.', 400);
            }

            $contacto = ContactoSolicitado::create([
                'empresa_id' => $validated['empresa_id'],
                'persona_id' => $validated['persona_id'],
                'estado' => 'pendiente',
                'notas_admin' => $validated['notas_admin'] ?? null,
            ]);

            return $this->successResponse($contacto, 'Solicitud de contacto creada correctamente.', 201);
        } catch (ValidationException $e) {
            return $this->errorResponse('Error de validación.', 422, $e->errors());
        }
    }

    public function cambiarEstado(Request $request, string $id): JsonResponse
    {
        $contacto = ContactoSolicitado::find($id);

        if (!$contacto) {
            return $this->errorResponse('Solicitud de contacto no encontrada.', 404);
        }

        try {
            $validated = $request->validate([
                'estado' => ['required', 'in:pendiente,contactado,entrevista,seleccionado,no-seleccionado,proceso-cerrado'],
                'notas_admin' => ['nullable', 'string'],
            ]);

            $datosActualizar = [
                'estado' => $validated['estado'],
                'notas_admin' => $validated['notas_admin'] ?? $contacto->notas_admin,
            ];

            if ($validated['estado'] === 'contactado') {
                $datosActualizar['fecha_contacto'] = now();
            }

            if ($validated['estado'] === 'entrevista') {
                $datosActualizar['fecha_entrevista'] = now();
            }

            if (in_array($validated['estado'], ['seleccionado', 'no-seleccionado', 'proceso-cerrado'])) {
                $datosActualizar['fecha_resultado'] = now();
            }

            $contacto->update($datosActualizar);

            return $this->successResponse($contacto, 'Estado de solicitud actualizado correctamente.');
        } catch (ValidationException $e) {
            return $this->errorResponse('Error de validación.', 422, $e->errors());
        }
    }

    public function estadisticas(): JsonResponse
    {
        $data = [
            'personas_total' => Persona::count(),
            'personas_activas' => Persona::where('activo', true)->count(),
            'personas_validadas' => Persona::where('validado', true)->count(),
            'empresas_total' => Empresa::count(),
            'empresas_activas' => Empresa::where('activo', true)->count(),
            'empresas_validadas' => Empresa::where('validado', true)->count(),
            'contactos_total' => ContactoSolicitado::count(),
            'contactos_pendientes' => ContactoSolicitado::where('estado', 'pendiente')->count(),
            'contactos_entrevista' => ContactoSolicitado::where('estado', 'entrevista')->count(),
            'contactos_seleccionados' => ContactoSolicitado::where('estado', 'seleccionado')->count(),
        ];

        return $this->successResponse($data, 'Estadísticas administrativas obtenidas correctamente.');
    }
}