<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cliente;
use App\Models\Pedido;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    /**
     * Display the clients with most pedidos report
     */
    public function index()
    {
        // Get clients with their pedido counts
        $clientesConMasPedidos = Cliente::select([
            'clientes.*',
            DB::raw('COUNT(pedidos.id) as total_pedidos'),
            DB::raw('COALESCE(SUM(pedidos.total), 0) as total_ventas')
        ])
        ->leftJoin('pedidos', 'clientes.id', '=', 'pedidos.cliente_id')
        ->groupBy('clientes.id', 'clientes.nombre', 'clientes.apellido', 'clientes.email', 'clientes.email_original', 'clientes.telefono', 'clientes.created_at', 'clientes.updated_at')
        ->orderBy('total_pedidos', 'desc')
        ->orderBy('total_ventas', 'desc')
        ->get();

        // Get some statistics
        $estadisticas = [
            'total_clientes' => Cliente::count(),
            'total_pedidos' => Pedido::count(),
            'total_ventas' => Pedido::sum('total'),
            'promedio_pedidos_por_cliente' => Cliente::count() > 0 ? round(Pedido::count() / Cliente::count(), 2) : 0
        ];

        return view('reports.index', compact('clientesConMasPedidos', 'estadisticas'));
    }
}
