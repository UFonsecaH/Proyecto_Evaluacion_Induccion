<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Cliente;
use App\Models\Pedido;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Carbon\Carbon;

class ReportController extends Controller
{
    /**
     * Get clients with most orders in the last month
     */
    public function clientesConMasPedidos(): JsonResponse
    {
        $lastMonth = Carbon::now()->subMonth();
        
        $clientesConMasPedidos = Cliente::withCount([
            'pedidos' => function ($query) use ($lastMonth) {
                $query->where('fecha_pedido', '>=', $lastMonth);
            }
        ])
        ->with(['pedidos' => function ($query) use ($lastMonth) {
            $query->where('fecha_pedido', '>=', $lastMonth);
        }])
        ->having('pedidos_count', '>', 0)
        ->orderBy('pedidos_count', 'desc')
        ->get();

        return response()->json([
            'success' => true,
            'data' => [
                'periodo' => 'Último mes',
                'fecha_inicio' => $lastMonth->format('Y-m-d'),
                'fecha_fin' => Carbon::now()->format('Y-m-d'),
                'clientes' => $clientesConMasPedidos
            ],
            'message' => 'Reporte de clientes con más pedidos generado exitosamente'
        ]);
    }

    /**
     * Get total sales by client in the last month
     */
    public function ventasPorCliente(): JsonResponse
    {
        $lastMonth = Carbon::now()->subMonth();
        
        $ventasPorCliente = Cliente::select('clientes.*')
            ->selectRaw('SUM(pedidos.total) as total_ventas')
            ->selectRaw('COUNT(pedidos.id) as total_pedidos')
            ->leftJoin('pedidos', 'clientes.id', '=', 'pedidos.cliente_id')
            ->where('pedidos.fecha_pedido', '>=', $lastMonth)
            ->groupBy('clientes.id', 'clientes.nombre', 'clientes.email', 'clientes.telefono', 'clientes.created_at', 'clientes.updated_at')
            ->orderBy('total_ventas', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => [
                'periodo' => 'Último mes',
                'fecha_inicio' => $lastMonth->format('Y-m-d'),
                'fecha_fin' => Carbon::now()->format('Y-m-d'),
                'ventas_por_cliente' => $ventasPorCliente
            ],
            'message' => 'Reporte de ventas por cliente generado exitosamente'
        ]);
    }

    /**
     * Get order statistics by status
     */
    public function estadisticasPedidos(): JsonResponse
    {
        $estadisticas = Pedido::select('estado')
            ->selectRaw('COUNT(*) as total')
            ->selectRaw('SUM(total) as valor_total')
            ->groupBy('estado')
            ->get();

        $totalGeneral = Pedido::selectRaw('COUNT(*) as total_pedidos')
            ->selectRaw('SUM(total) as valor_total_general')
            ->first();

        return response()->json([
            'success' => true,
            'data' => [
                'estadisticas_por_estado' => $estadisticas,
                'total_general' => $totalGeneral
            ],
            'message' => 'Estadísticas de pedidos generadas exitosamente'
        ]);
    }

    /**
     * Get monthly sales report
     */
    public function reporteVentasMensual(): JsonResponse
    {
        $ventasMensuales = Pedido::selectRaw('YEAR(fecha_pedido) as año')
            ->selectRaw('MONTH(fecha_pedido) as mes')
            ->selectRaw('COUNT(*) as total_pedidos')
            ->selectRaw('SUM(total) as total_ventas')
            ->where('estado', '!=', 'cancelado')
            ->groupBy('año', 'mes')
            ->orderBy('año', 'desc')
            ->orderBy('mes', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => [
                'ventas_mensuales' => $ventasMensuales
            ],
            'message' => 'Reporte de ventas mensuales generado exitosamente'
        ]);
    }

    /**
     * Get custom date range report
     */
    public function reporteRangoFechas(Request $request): JsonResponse
    {
        $request->validate([
            'fecha_inicio' => 'required|date',
            'fecha_fin' => 'required|date|after_or_equal:fecha_inicio'
        ]);

        $fechaInicio = Carbon::parse($request->fecha_inicio);
        $fechaFin = Carbon::parse($request->fecha_fin);

        $ventas = Pedido::with('cliente')
            ->whereBetween('fecha_pedido', [$fechaInicio, $fechaFin])
            ->orderBy('fecha_pedido', 'desc')
            ->get();

        $resumen = [
            'total_pedidos' => $ventas->count(),
            'total_ventas' => $ventas->sum('total'),
            'promedio_por_pedido' => $ventas->count() > 0 ? $ventas->sum('total') / $ventas->count() : 0
        ];

        return response()->json([
            'success' => true,
            'data' => [
                'fecha_inicio' => $fechaInicio->format('Y-m-d'),
                'fecha_fin' => $fechaFin->format('Y-m-d'),
                'resumen' => $resumen,
                'pedidos' => $ventas
            ],
            'message' => 'Reporte de rango de fechas generado exitosamente'
        ]);
    }
}
