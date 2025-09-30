<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Pedido;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\ValidationException;

class PedidoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): JsonResponse
    {
        $query = Pedido::with('cliente');
        
        // Filter by cliente_id if provided
        if ($request->has('cliente_id')) {
            $query->where('cliente_id', $request->cliente_id);
        }
        
        // Filter by status if provided
        if ($request->has('estado')) {
            $query->where('estado', $request->estado);
        }
        
        $pedidos = $query->orderBy('fecha_pedido', 'desc')->get();

        return response()->json([
            'success' => true,
            'data' => $pedidos,
            'message' => 'Pedidos obtenidos exitosamente'
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'cliente_id' => 'required|exists:clientes,id',
                'producto' => 'required|string|max:255',
                'precio' => 'required|numeric|min:0',
                'cantidad' => 'required|integer|min:1',
                'estado' => 'nullable|in:pendiente,procesando,completado,cancelado'
            ]);

            $total = $validated['precio'] * $validated['cantidad'];
            
            $pedido = Pedido::create([
                ...$validated,
                'total' => $total,
                'estado' => $validated['estado'] ?? 'pendiente',
                'fecha_pedido' => now()
            ]);

            return response()->json([
                'success' => true,
                'data' => $pedido->load('cliente'),
                'message' => 'Pedido creado exitosamente'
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
        $pedido = Pedido::with('cliente')->find($id);

        if (!$pedido) {
            return response()->json([
                'success' => false,
                'message' => 'Pedido no encontrado'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $pedido,
            'message' => 'Pedido obtenido exitosamente'
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id): JsonResponse
    {
        try {
            $pedido = Pedido::find($id);

            if (!$pedido) {
                return response()->json([
                    'success' => false,
                    'message' => 'Pedido no encontrado'
                ], 404);
            }

            $validated = $request->validate([
                'cliente_id' => 'sometimes|required|exists:clientes,id',
                'producto' => 'sometimes|required|string|max:255',
                'precio' => 'sometimes|required|numeric|min:0',
                'cantidad' => 'sometimes|required|integer|min:1',
                'estado' => 'sometimes|required|in:pendiente,procesando,completado,cancelado'
            ]);

            // Recalculate total if price or quantity changed
            if (isset($validated['precio']) || isset($validated['cantidad'])) {
                $precio = $validated['precio'] ?? $pedido->precio;
                $cantidad = $validated['cantidad'] ?? $pedido->cantidad;
                $validated['total'] = $precio * $cantidad;
            }

            $pedido->update($validated);

            return response()->json([
                'success' => true,
                'data' => $pedido->fresh()->load('cliente'),
                'message' => 'Pedido actualizado exitosamente'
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
        $pedido = Pedido::find($id);

        if (!$pedido) {
            return response()->json([
                'success' => false,
                'message' => 'Pedido no encontrado'
            ], 404);
        }

        $pedido->delete();

        return response()->json([
            'success' => true,
            'message' => 'Pedido eliminado exitosamente'
        ]);
    }
}
