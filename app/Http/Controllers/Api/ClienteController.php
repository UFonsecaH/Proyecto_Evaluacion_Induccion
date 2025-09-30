<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Cliente;
use App\Rules\ValidEmail;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\ValidationException;

class ClienteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): JsonResponse
    {
        $clientes = Cliente::with('pedidos')->get();
        
        return response()->json([
            'success' => true,
            'data' => $clientes,
            'message' => 'Clientes obtenidos exitosamente'
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): JsonResponse
    {
        try {
            // Custom validation for email uniqueness on email_original field
            $emailExists = Cliente::where('email_original', $request->email)->exists();
            
            if ($emailExists) {
                return response()->json([
                    'success' => false,
                    'message' => 'Este correo electrónico ya está registrado',
                    'errors' => ['email' => ['Este correo electrónico ya está registrado']]
                ], 422);
            }

            $validated = $request->validate([
                'nombre' => [
                    'required',
                    'string',
                    'max:255',
                    'min:2'
                ],
                'apellido' => [
                    'nullable',
                    'string',
                    'max:255'
                ],
                'email' => [
                    'required',
                    new ValidEmail()
                ],
                'telefono' => [
                    'nullable',
                    'string',
                    'max:20',
                    'min:8'
                ]
            ], [
                'nombre.required' => 'El nombre es obligatorio',
                'nombre.min' => 'El nombre debe tener al menos 2 caracteres',
                'apellido.max' => 'El apellido no puede exceder 255 caracteres',
                'email.required' => 'El correo electrónico es obligatorio',
                'telefono.max' => 'El teléfono no puede exceder 20 dígitos',
                'telefono.min' => 'El teléfono debe tener al menos 8 dígitos'
            ]);

            $cliente = Cliente::create($validated);

            return response()->json([
                'success' => true,
                'data' => $cliente,
                'message' => 'Cliente creado exitosamente'
            ], 201);

        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error de validación',
                'errors' => $e->errors()
            ], 422);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id): JsonResponse
    {
        $cliente = Cliente::with('pedidos')->find($id);

        if (!$cliente) {
            return response()->json([
                'success' => false,
                'message' => 'Cliente no encontrado'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $cliente,
            'message' => 'Cliente obtenido exitosamente'
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id): JsonResponse
    {
        try {
            $cliente = Cliente::find($id);

            if (!$cliente) {
                return response()->json([
                    'success' => false,
                    'message' => 'Cliente no encontrado'
                ], 404);
            }

            // Custom validation for email uniqueness on email_original field
            if ($request->has('email')) {
                $emailExists = Cliente::where('email_original', $request->email)
                    ->where('id', '!=', $id)
                    ->exists();
                
                if ($emailExists) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Este correo electrónico ya está registrado',
                        'errors' => ['email' => ['Este correo electrónico ya está registrado']]
                    ], 422);
                }
            }

            $validated = $request->validate([
                'nombre' => [
                    'sometimes',
                    'required',
                    'string',
                    'max:255',
                    'min:2'
                ],
                'apellido' => [
                    'nullable',
                    'string',
                    'max:255'
                ],
                'email' => [
                    'sometimes',
                    'required',
                    new ValidEmail()
                ],
                'telefono' => [
                    'nullable',
                    'string',
                    'max:20',
                    'min:8'
                ]
            ], [
                'nombre.required' => 'El nombre es obligatorio',
                'nombre.min' => 'El nombre debe tener al menos 2 caracteres',
                'apellido.max' => 'El apellido no puede exceder 255 caracteres',
                'email.required' => 'El correo electrónico es obligatorio',
                'telefono.max' => 'El teléfono no puede exceder 20 dígitos',
                'telefono.min' => 'El teléfono debe tener al menos 8 dígitos'
            ]);

            $cliente->update($validated);

            return response()->json([
                'success' => true,
                'data' => $cliente->fresh(),
                'message' => 'Cliente actualizado exitosamente'
            ]);

        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error de validación',
                'errors' => $e->errors()
            ], 422);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id): JsonResponse
    {
        $cliente = Cliente::find($id);

        if (!$cliente) {
            return response()->json([
                'success' => false,
                'message' => 'Cliente no encontrado'
            ], 404);
        }

        $cliente->delete();

        return response()->json([
            'success' => true,
            'message' => 'Cliente eliminado exitosamente'
        ]);
    }
}
