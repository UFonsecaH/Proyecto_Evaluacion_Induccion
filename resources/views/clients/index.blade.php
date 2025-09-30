<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Clientes</title>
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

        .btn-new-client {
            background: rgba(255, 255, 255, 0.2);
            border: 1px solid rgba(255, 255, 255, 0.3);
            color: white;
            font-weight: 500;
            padding: 0.75rem 1.5rem;
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        .btn-new-client:hover {
            background: rgba(255, 255, 255, 0.3);
            color: white;
            transform: translateY(-1px);
        }

        .table-container {
            padding: 0;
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

        .client-id {
            background: #667eea;
            color: white;
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .client-email {
            color: #667eea;
            text-decoration: none;
            font-weight: 500;
        }

        .client-email:hover {
            color: #764ba2;
            text-decoration: none;
        }

        .client-phone {
            color: #28a745;
            text-decoration: none;
            font-weight: 500;
        }

        .client-phone:hover {
            color: #20c997;
            text-decoration: none;
        }

        .action-buttons .btn {
            border-radius: 6px;
            padding: 0.5rem 0.75rem;
            margin: 0 2px;
            font-size: 0.85rem;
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

        .alert {
            border: none;
            border-radius: 8px;
            font-weight: 500;
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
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
                                <div class="stat-number">{{ $clientes->count() }}</div>
                                <div class="stat-label">Total Clientes</div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="stat-item">
                                <div class="stat-number">{{ $clientes->where('telefono', '!=', null)->count() }}</div>
                                <div class="stat-label">Con Teléfono</div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="stat-item">
                                <div class="stat-number">
                                    {{ $clientes->filter(function ($cliente) {return str_contains($cliente->email, '@gmail.com');})->count() }}
                                </div>
                                <div class="stat-label">Gmail</div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="stat-item">
                                <div class="stat-number">
                                    {{ $clientes->where('created_at', '>=', now()->subDays(7))->count() }}</div>
                                <div class="stat-label">Esta Semana</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="main-card">
                    <div class="card-header">
                        <div class="d-flex justify-content-between align-items-center">
                            <h1 class="h3 mb-0 card-title">
                                <i class="fas fa-users me-2"></i>Lista de Clientes
                            </h1>
                            <div class="d-flex gap-2">
                                <a href="{{ route('reports.index') }}" class="btn btn-outline-light">
                                    <i class="fas fa-chart-bar me-1"></i>Clientes con más pedidos
                                </a>
                                <a href="{{ route('clients.create') }}" class="btn btn-new-client">
                                    <i class="fas fa-plus me-1"></i>Nuevo Cliente
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="card-body p-0">
                        @if (session('success'))
                            <div class="alert alert-success alert-dismissible fade show m-3" role="alert">
                                <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        <div class="table-container">
                            <div class="table-responsive">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th scope="col">ID</th>
                                            <th scope="col">Nombre</th>
                                            <th scope="col">Email</th>
                                            <th scope="col">Teléfono</th>
                                            <th scope="col">Acciones</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($clientes as $cliente)
                                            <tr>
                                                <td>
                                                    <span class="client-id">{{ $cliente->id }}</span>
                                                </td>
                                                <td>
                                                    <strong>{{ $cliente->nombre }}
                                                        {{ $cliente->apellido ?? '' }}</strong>
                                                </td>
                                                <td>
                                                    <a href="mailto:{{ $cliente->email }}" class="client-email">
                                                        <i class="fas fa-envelope me-1"></i>{{ $cliente->email }}
                                                    </a>
                                                </td>
                                                <td>
                                                    @if ($cliente->telefono)
                                                        <a href="tel:{{ $cliente->telefono }}" class="client-phone">
                                                            <i class="fas fa-phone me-1"></i>{{ $cliente->telefono }}
                                                        </a>
                                                    @else
                                                        <span class="text-muted">
                                                            <i class="fas fa-phone-slash me-1"></i>No disponible
                                                        </span>
                                                    @endif
                                                </td>
                                                <td>
                                                    <div class="action-buttons">
                                                        <a href="{{ route('pedidos.create', $cliente->id) }}"
                                                            class="btn btn-sm btn-success" title="Solicitar Pedido">
                                                            <i class="fas fa-shopping-cart me-1"></i>Solicitar Pedido
                                                        </a>
                                                    </div>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="5">
                                                    <div class="empty-state">
                                                        <i class="fas fa-users fa-3x mb-3"></i>
                                                        <h5 class="mb-3">No hay clientes registrados</h5>
                                                        <p class="mb-4">Comienza agregando tu primer cliente</p>
                                                        <a href="{{ route('clients.create') }}"
                                                            class="btn btn-primary">
                                                            <i class="fas fa-plus me-1"></i>Agregar Cliente
                                                        </a>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
