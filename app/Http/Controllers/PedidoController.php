<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pedido;
use App\Models\Cliente;

class PedidoController extends Controller
{
    /**
     * Display a listing of pedidos (web view)
     */
    public function index()
    {
        $pedidos = Pedido::with('cliente')->orderBy('fecha_pedido', 'desc')->get();
        $clientes = Cliente::all();
        
        return view('pedidos.index', compact('pedidos', 'clientes'));
    }

    /**
     * Show the form for creating a new pedido
     */
    public function create(Cliente $cliente)
    {
        $clientes = Cliente::all();
        return view('pedidos.create', compact('clientes', 'cliente'));
    }

    /**
     * Store a newly created pedido (web form submission)
     */
    public function store(Request $request)
    {
        $request->validate([
            'cliente_id' => 'required|exists:clientes,id',
            'producto' => 'required|string|max:255',
            'precio' => 'required|numeric|min:0',
            'cantidad' => 'required|integer|min:1',
            'estado' => 'nullable|in:pendiente,procesando,completado,cancelado'
        ]);

        $total = $request->precio * $request->cantidad;

        Pedido::create([
            'cliente_id' => $request->cliente_id,
            'producto' => $request->producto,
            'precio' => $request->precio,
            'cantidad' => $request->cantidad,
            'total' => $total,
            'estado' => $request->estado ?? 'pendiente',
            'fecha_pedido' => now()
        ]);

        return redirect()->route('clients.index')->with('success', 'Pedido creado exitosamente');
    }

    /**
     * Display the specified pedido
     */
    public function show(Pedido $pedido)
    {
        return view('pedidos.show', compact('pedido'));
    }

    /**
     * Show the form for editing the specified pedido
     */
    public function edit(Pedido $pedido)
    {
        $clientes = Cliente::all();
        return view('pedidos.edit', compact('pedido', 'clientes'));
    }

    /**
     * Update the specified pedido (web form submission)
     */
    public function update(Request $request, Pedido $pedido)
    {
        $request->validate([
            'cliente_id' => 'required|exists:clientes,id',
            'producto' => 'required|string|max:255',
            'precio' => 'required|numeric|min:0',
            'cantidad' => 'required|integer|min:1',
            'estado' => 'required|in:pendiente,procesando,completado,cancelado'
        ]);

        $total = $request->precio * $request->cantidad;

        $pedido->update([
            'cliente_id' => $request->cliente_id,
            'producto' => $request->producto,
            'precio' => $request->precio,
            'cantidad' => $request->cantidad,
            'total' => $total,
            'estado' => $request->estado
        ]);

        return redirect()->route('pedidos.index')->with('success', 'Pedido actualizado exitosamente');
    }

    /**
     * Remove the specified pedido
     */
    public function destroy(Pedido $pedido)
    {
        $pedido->delete();
        return redirect()->route('pedidos.index')->with('success', 'Pedido eliminado exitosamente');
    }
}
