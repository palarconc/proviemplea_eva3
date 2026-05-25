<?php

namespace App\Http\Controllers;

use App\Models\Persona;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class PersonaController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Persona::query()
            ->where('activo', true)
            ->orderByDesc('created_at');

        if ($request->has('validado')) {
            $query->where('validado', filter_var($request->validado, FILTER_VALIDATE_BOOLEAN));
        }

        if ($request->filled('nivel_educacional')) {
            $query->where('nivel_educacional', $request->nivel_educacional);
        }

        if ($request->filled('modalidad')) {
            $query->where('modalidad', $request->modalidad);
        }

        if ($request->filled('tipo_jornada')) {
            $query->where('tipo_jornada', $request->tipo_jornada);
        }

        $personas = $query->get()->map(function ($persona) {
            return $persona->getCvCiego();
        });

        return $this->successResponse($personas, 'Listado de talentos obtenido correctamente.');
    }

    public function store(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate($this->rules());

            $validated['codigo_talento'] = 'PROV-' . now()->year . '-' . strtoupper(Str::random(6));
            $validated['porcentaje_completitud'] = $this->calcularCompletitud($validated);

            $persona = Persona::create($validated);

            return $this->successResponse($persona, 'Talento registrado correctamente.', 201);
        } catch (ValidationException $e) {
            return $this->errorResponse('Error de validación.', 422, $e->errors());
        }
    }

    public function show(string $id): JsonResponse
    {
        $persona = Persona::find($id);

        if (!$persona) {
            return $this->errorResponse('Persona no encontrada.', 404);
        }

        return $this->successResponse($persona, 'Detalle de persona obtenido correctamente.');
    }

    public function update(Request $request, string $id): JsonResponse
    {
        $persona = Persona::find($id);

        if (!$persona) {
            return $this->errorResponse('Persona no encontrada.', 404);
        }

        try {
            $validated = $request->validate($this->rules($id, true));
            $validated['porcentaje_completitud'] = $this->calcularCompletitud(array_merge($persona->toArray(), $validated));

            $persona->update($validated);

            return $this->successResponse($persona, 'Perfil de talento actualizado correctamente.');
        } catch (ValidationException $e) {
            return $this->errorResponse('Error de validación.', 422, $e->errors());
        }
    }

    public function destroy(string $id): JsonResponse
    {
        $persona = Persona::find($id);

        if (!$persona) {
            return $this->errorResponse('Persona no encontrada.', 404);
        }

        $persona->update([
            'activo' => false,
        ]);

        return $this->successResponse(null, 'Persona desactivada correctamente.');
    }

    public function validar(string $id): JsonResponse
    {
        $persona = Persona::find($id);

        if (!$persona) {
            return $this->errorResponse('Persona no encontrada.', 404);
        }

        $persona->update([
            'validado' => true,
        ]);

        return $this->successResponse($persona, 'Persona validada correctamente.');
    }

    private function rules(?string $id = null, bool $isUpdate = false): array
    {
        $required = $isUpdate ? 'sometimes' : 'required';

        return [
            'email' => [$required, 'email', 'max:255', 'unique:personas,email,' . $id],
            'telefono' => ['nullable', 'string', 'max:20'],
            'comprobante_residencia' => ['nullable', 'string', 'max:255'],
            'resumen' => ['nullable', 'string'],
            'nivel_educacional' => ['nullable', 'in:basica,media,tecnica,universitaria,postgrado'],
            'titulo_carrera' => ['nullable', 'string', 'max:255'],
            'anio_egreso' => ['nullable', 'integer', 'min:1950', 'max:' . now()->year],
            'anios_experiencia' => ['nullable', 'integer', 'min:0', 'max:60'],
            'areas_experiencia' => ['nullable', 'array'],
            'competencias' => ['nullable', 'array'],
            'rango_renta' => ['nullable', 'string', 'max:100'],
            'tipo_jornada' => ['nullable', 'in:completa,part-time,por-horas'],
            'modalidad' => ['nullable', 'in:presencial,remoto,hibrido'],
            'cursos' => ['nullable', 'array'],
            'idiomas' => ['nullable', 'array'],
            'portafolio_url' => ['nullable', 'url'],
            'persona_discapacidad' => ['nullable', 'boolean'],
        ];
    }

    private function calcularCompletitud(array $data): int
    {
        $campos = [
            'email',
            'telefono',
            'resumen',
            'nivel_educacional',
            'titulo_carrera',
            'anio_egreso',
            'anios_experiencia',
            'areas_experiencia',
            'competencias',
            'rango_renta',
            'tipo_jornada',
            'modalidad',
            'cursos',
            'idiomas',
            'portafolio_url',
        ];

        $completos = 0;

        foreach ($campos as $campo) {
            if (!empty($data[$campo])) {
                $completos++;
            }
        }

        return (int) round(($completos / count($campos)) * 100);
    }
}