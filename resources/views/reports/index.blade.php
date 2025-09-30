<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clientes con más Pedidos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
        }

        .main-card {
            background: white;
            border-radius: 16px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            border: none;
            overflow: hidden;
        }

        .card-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            padding: 2rem;
            color: white;
        }

        .card-title {
            font-weight: 600;
            margin: 0;
        }

        .btn-back {
            background: rgba(255, 255, 255, 0.2);
            border: 1px solid rgba(255, 255, 255, 0.3);
            color: white;
            font-weight: 500;
            padding: 0.75rem 1.5rem;
            border-radius: 8px;
            transition: all 0.3s ease;
            text-decoration: none;
        }

        .btn-back:hover {
            background: rgba(255, 255, 255, 0.3);
            color: white;
            transform: translateY(-1px);
            text-decoration: none;
        }

        .stats-card {
            background: white;
            border-radius: 12px;
            padding: 1.5rem;
            margin-bottom: 2rem;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
        }

        .stat-item {
            text-align: center;
        }

        .stat-number {
            font-size: 2rem;
            font-weight: 600;
            color: #667eea;
            margin-bottom: 0.5rem;
        }

        .stat-label {
            color: #6c757d;
            font-size: 0.9rem;
            font-weight: 500;
        }

        .table {
            margin: 0;
        }

        .table thead th {
            background: #f8f9fa;
            color: #495057;
            font-weight: 600;
            border: none;
            padding: 1rem;
            font-size: 0.9rem;
        }

        .table tbody td {
            padding: 1rem;
            border: none;
            vertical-align: middle;
        }

        .table tbody tr {
            border-bottom: 1px solid #f1f3f4;
            transition: background-color 0.2s ease;
        }

        .table tbody tr:hover {
            background-color: #f8f9fa;
        }

        .ranking-badge {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 0.5rem 0.75rem;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: 600;
            min-width: 40px;
            text-align: center;
            display: inline-block;
        }

        .ranking-1 {
            background: linear-gradient(135deg, #ffd700 0%, #ffed4e 100%);
            color: #333;
        }

        .ranking-2 {
            background: linear-gradient(135deg, #c0c0c0 0%, #e5e5e5 100%);
            color: #333;
        }

        .ranking-3 {
            background: linear-gradient(135deg, #cd7f32 0%, #daa520 100%);
            color: white;
        }

        .client-info {
            display: flex;
            align-items: center;
        }

        .client-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
            margin-right: 1rem;
        }

        .client-details h6 {
            margin: 0;
            font-weight: 600;
            color: #495057;
        }

        .client-details small {
            color: #6c757d;
        }

        .pedidos-count {
            background: #28a745;
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 1rem;
            font-weight: 600;
            min-width: 60px;
            text-align: center;
            display: inline-block;
        }

        .ventas-total {
            color: #28a745;
            font-weight: 600;
            font-size: 1.1rem;
        }

        .empty-state {
            padding: 3rem 2rem;
            text-align: center;
            color: #6c757d;
        }

        .empty-state i {
            color: #dee2e6;
            margin-bottom: 1rem;
        }

        .medal-icon {
            font-size: 1.5rem;
            margin-right: 0.5rem;
        }

        .gold {
            color: #ffd700;
        }

        .silver {
            color: #c0c0c0;
        }

        .bronze {
            color: #cd7f32;
        }
    </style>
</head>

<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-12">
                <!-- Stats Card -->
                <div class="stats-card">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="stat-item">
                                <div class="stat-number">{{ $estadisticas['total_clientes'] }}</div>
                                <div class="stat-label">Total Clientes</div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="stat-item">
                                <div class="stat-number">{{ $estadisticas['total_pedidos'] }}</div>
                                <div class="stat-label">Total Pedidos</div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="stat-item">
                                <div class="stat-number">${{ number_format($estadisticas['total_ventas'], 2) }}</div>
                                <div class="stat-label">Total Ventas</div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="stat-item">
                                <div class="stat-number">{{ $estadisticas['promedio_pedidos_por_cliente'] }}</div>
                                <div class="stat-label">Promedio Pedidos/Cliente</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="main-card">
                    <div class="card-header">
                        <div class="d-flex justify-content-between align-items-center">
                            <h1 class="h3 mb-0 card-title">
                                <i class="fas fa-trophy me-2"></i>Clientes con más Pedidos
                            </h1>
                            <a href="{{ route('clients.index') }}" class="btn btn-back">
                                <i class="fas fa-arrow-left me-1"></i>Volver
                            </a>
                        </div>
                    </div>
                    <div class="card-body">
                        @if ($clientesConMasPedidos->count() > 0)
                            <div class="table-responsive">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th scope="col" style="width: 80px;">Ranking</th>
                                            <th scope="col">Cliente</th>
                                            <th scope="col" style="width: 120px;">Total Pedidos</th>
                                            <th scope="col" style="width: 120px;">Total Ventas</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($clientesConMasPedidos as $index => $cliente)
                                            <tr>
                                                <td>
                                                    @if ($index == 0)
                                                        <span class="ranking-badge ranking-1">
                                                            <i class="fas fa-medal gold medal-icon"></i>1
                                                        </span>
                                                    @elseif($index == 1)
                                                        <span class="ranking-badge ranking-2">
                                                            <i class="fas fa-medal silver medal-icon"></i>2
                                                        </span>
                                                    @elseif($index == 2)
                                                        <span class="ranking-badge ranking-3">
                                                            <i class="fas fa-medal bronze medal-icon"></i>3
                                                        </span>
                                                    @else
                                                        <span class="ranking-badge">{{ $index + 1 }}</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    <div class="client-info">
                                                        <div class="client-avatar">
                                                            {{ strtoupper(substr($cliente->nombre, 0, 1)) }}
                                                        </div>
                                                        <div class="client-details">
                                                            <h6>{{ $cliente->nombre }} {{ $cliente->apellido ?? '' }}
                                                            </h6>
                                                            <small>{{ $cliente->email }}</small>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <span class="pedidos-count">{{ $cliente->total_pedidos }}</span>
                                                </td>
                                                <td>
                                                    <span
                                                        class="ventas-total">${{ number_format($cliente->total_ventas, 2) }}</span>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="empty-state">
                                <i class="fas fa-users fa-3x mb-3"></i>
                                <h5 class="mb-3">No hay clientes con pedidos</h5>
                                <p class="mb-4">Los clientes aparecerán aquí una vez que realicen pedidos</p>
                                <a href="{{ route('clients.index') }}" class="btn btn-primary">
                                    <i class="fas fa-arrow-left me-1"></i>Volver a Clientes
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
