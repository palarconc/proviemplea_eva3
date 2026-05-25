<?php

namespace App\Http\Controllers;

use App\Models\Empresa;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class EmpresaController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Empresa::query()
            ->where('activo', true)
            ->orderByDesc('created_at');

        if ($request->has('validado')) {
            $query->where('validado', filter_var($request->validado, FILTER_VALIDATE_BOOLEAN));
        }

        if ($request->filled('rubro')) {
            $query->where('rubro', $request->rubro);
        }

        if ($request->filled('tipo_empresa')) {
            $query->where('tipo_empresa', $request->tipo_empresa);
        }

        $empresas = $query->get();

        return $this->successResponse($empresas, 'Listado de empresas obtenido correctamente.');
    }

    public function store(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate($this->rules());

            $empresa = Empresa::create($validated);

            return $this->successResponse($empresa, 'Empresa registrada correctamente.', 201);
        } catch (ValidationException $e) {
            return $this->errorResponse('Error de validación.', 422, $e->errors());
        }
    }

    public function show(string $id): JsonResponse
    {
        $empresa = Empresa::find($id);

        if (!$empresa) {
            return $this->errorResponse('Empresa no encontrada.', 404);
        }

        return $this->successResponse($empresa, 'Detalle de empresa obtenido correctamente.');
    }

    public function update(Request $request, string $id): JsonResponse
    {
        $empresa = Empresa::find($id);

        if (!$empresa) {
            return $this->errorResponse('Empresa no encontrada.', 404);
        }

        try {
            $validated = $request->validate($this->rules($id, true));

            $empresa->update($validated);

            return $this->successResponse($empresa, 'Empresa actualizada correctamente.');
        } catch (ValidationException $e) {
            return $this->errorResponse('Error de validación.', 422, $e->errors());
        }
    }

    public function destroy(string $id): JsonResponse
    {
        $empresa = Empresa::find($id);

        if (!$empresa) {
            return $this->errorResponse('Empresa no encontrada.', 404);
        }

        $empresa->update([
            'activo' => false,
        ]);

        return $this->successResponse(null, 'Empresa desactivada correctamente.');
    }

    public function validar(string $id): JsonResponse
    {
        $empresa = Empresa::find($id);

        if (!$empresa) {
            return $this->errorResponse('Empresa no encontrada.', 404);
        }

        $empresa->update([
            'validado' => true,
        ]);

        return $this->successResponse($empresa, 'Empresa validada correctamente.');
    }

    private function rules(?string $id = null, bool $isUpdate = false): array
    {
        $required = $isUpdate ? 'sometimes' : 'required';

        return [
            'nombre_empresa' => [$required, 'string', 'max:255'],
            'rut_empresa' => [$required, 'string', 'max:20', 'unique:empresas,rut_empresa,' . $id],
            'email' => [$required, 'email', 'max:255', 'unique:empresas,email,' . $id],
            'logo_url' => ['nullable', 'url'],
            'rubro' => ['nullable', 'string', 'max:100'],
            'tipo_empresa' => [$required, 'in:contratacion-directa,est,outsourcing'],
            'presentacion' => ['nullable', 'string'],
            'beneficios' => ['nullable', 'array'],
            'contacto_nombre' => [$required, 'string', 'max:255'],
            'contacto_email' => [$required, 'email', 'max:255'],
            'contacto_telefono' => ['nullable', 'string', 'max:20'],
        ];
    }
}