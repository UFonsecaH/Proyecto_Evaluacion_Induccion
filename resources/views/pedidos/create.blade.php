<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nuevo Pedido</title>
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
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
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

        .form-container {
            padding: 2rem;
        }

        .form-floating {
            position: relative;
            margin-bottom: 1.5rem;
        }

        .form-floating .form-control {
            padding-left: 3rem;
            border: 2px solid #e9ecef;
            border-radius: 12px;
            font-size: 1rem;
            transition: all 0.3s ease;
        }

        .form-floating .form-control:focus {
            border-color: #28a745;
            box-shadow: 0 0 0 0.2rem rgba(40, 167, 69, 0.25);
        }

        .form-floating label {
            color: #6c757d;
            font-weight: 500;
        }

        .form-floating .form-control:focus ~ label,
        .form-floating .form-control:not(:placeholder-shown) ~ label {
            color: #28a745;
            transform: scale(0.85) translateY(-0.5rem) translateX(0.15rem);
        }

        .form-icon {
            position: absolute;
            top: 50%;
            left: 1rem;
            transform: translateY(-50%);
            color: #adb5bd;
            z-index: 3;
        }

        .form-floating:focus-within .form-icon {
            color: #28a745;
        }

        .btn-submit {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            border: none;
            color: white;
            font-weight: 600;
            padding: 0.75rem 2rem;
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        .btn-submit:hover {
            background: linear-gradient(135deg, #218838 0%, #1ea085 100%);
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(40, 167, 69, 0.3);
        }

        .btn-cancel {
            background: #6c757d;
            border: none;
            color: white;
            font-weight: 500;
            padding: 0.75rem 1.5rem;
            border-radius: 8px;
            transition: all 0.3s ease;
            text-decoration: none;
        }

        .btn-cancel:hover {
            background: #5a6268;
            color: white;
            transform: translateY(-1px);
            text-decoration: none;
        }

        .client-info {
            background: linear-gradient(135deg, #e3f2fd 0%, #f3e5f5 100%);
            border-radius: 12px;
            padding: 1.5rem;
            margin-bottom: 2rem;
            border-left: 4px solid #28a745;
        }

        .client-info h6 {
            color: #28a745;
            font-weight: 600;
            margin-bottom: 0.5rem;
        }

        .client-info p {
            margin: 0;
            color: #495057;
        }

        .required-asterisk {
            color: #dc3545;
            font-weight: bold;
        }

        .form-text {
            font-size: 0.875rem;
            color: #6c757d;
            margin-top: 0.5rem;
        }

        /* Enhanced error styling */
        .invalid-feedback {
            display: block !important;
            font-weight: 500;
            margin-top: 0.5rem;
        }

        .form-control.is-invalid {
            border-color: #dc3545;
            box-shadow: 0 0 0 0.2rem rgba(220, 53, 69, 0.25);
        }

        .form-control.is-invalid:focus {
            border-color: #dc3545;
            box-shadow: 0 0 0 0.2rem rgba(220, 53, 69, 0.25);
        }

        .alert-danger {
            background: linear-gradient(135deg, #f8d7da 0%, #f5c6cb 100%);
            border: 1px solid #f1aeb5;
            color: #721c24;
        }

        .alert-danger .alert-heading {
            color: #721c24;
            font-weight: 600;
        }

        .alert-success {
            background: linear-gradient(135deg, #d1edff 0%, #c3e6ff 100%);
            border: 1px solid #a8d8ff;
            color: #0c5460;
        }

        .alert-success .alert-heading {
            color: #0c5460;
            font-weight: 600;
        }
    </style>
</head>

<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="main-card">
                    <div class="card-header">
                        <div class="d-flex justify-content-between align-items-center">
                            <h1 class="h3 mb-0 card-title">
                                <i class="fas fa-shopping-cart me-2"></i>Nuevo Pedido
                            </h1>
                            <a href="{{ route('clients.index') }}" class="btn btn-back">
                                <i class="fas fa-arrow-left me-1"></i>Volver
                            </a>
                        </div>
                    </div>
                    <div class="card-body">
                        @if (session('success'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-check-circle me-3 fs-4"></i>
                                    <div>
                                        <h6 class="alert-heading mb-0">{{ session('success') }}</h6>
                                    </div>
                                </div>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif

                        @if ($errors->any())
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-exclamation-triangle me-3 fs-4"></i>
                                    <div>
                                        <h6 class="alert-heading mb-2">Por favor corrige los siguientes errores:</h6>
                                        <ul class="mb-0">
                                            @foreach ($errors->all() as $error)
                                                <li class="mb-1">{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif

                        <!-- Client Information -->
                        <div class="client-info">
                            <h6><i class="fas fa-user me-2"></i>Cliente Seleccionado</h6>
                            <p><strong>Nombre:</strong> {{ $cliente->nombre }} {{ $cliente->apellido ?? '' }}</p>
                            <p><strong>Email:</strong> {{ $cliente->email }}</p>
                            <p><strong>Teléfono:</strong> {{ $cliente->telefono ?? 'No disponible' }}</p>
                        </div>

                        <form action="{{ route('pedidos.store') }}" method="POST" class="needs-validation" novalidate>
                            @csrf
                            <input type="hidden" name="cliente_id" value="{{ $cliente->id }}">
                            
                            <div class="form-container">
                                <div class="form-floating">
                                    <input type="text" class="form-control @error('producto') is-invalid @enderror"
                                        id="producto" name="producto" value="{{ old('producto') }}"
                                        placeholder="Ingresa el producto" required>
                                    <label for="producto">
                                        <i class="fas fa-box me-2"></i>Producto <span class="required-asterisk">*</span>
                                    </label>
                                    <i class="fas fa-box form-icon"></i>
                                    <div class="form-text">Ejemplo: Laptop HP, iPhone 15, etc.</div>
                                    @error('producto')
                                        <div class="invalid-feedback d-block">
                                            <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-floating">
                                            <input type="number" step="0.01" class="form-control @error('precio') is-invalid @enderror"
                                                id="precio" name="precio" value="{{ old('precio') }}"
                                                placeholder="Ingresa el precio" required min="0">
                                            <label for="precio">
                                                <i class="fas fa-dollar-sign me-2"></i>Precio Unitario <span class="required-asterisk">*</span>
                                            </label>
                                            <i class="fas fa-dollar-sign form-icon"></i>
                                            @error('precio')
                                                <div class="invalid-feedback d-block">
                                                    <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                                </div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-floating">
                                            <input type="number" class="form-control @error('cantidad') is-invalid @enderror"
                                                id="cantidad" name="cantidad" value="{{ old('cantidad', 1) }}"
                                                placeholder="Ingresa la cantidad" required min="1">
                                            <label for="cantidad">
                                                <i class="fas fa-hashtag me-2"></i>Cantidad <span class="required-asterisk">*</span>
                                            </label>
                                            <i class="fas fa-hashtag form-icon"></i>
                                            @error('cantidad')
                                                <div class="invalid-feedback d-block">
                                                    <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                                </div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="form-floating">
                                    <select class="form-select @error('estado') is-invalid @enderror" id="estado" name="estado">
                                        <option value="">Selecciona el estado</option>
                                        <option value="pendiente" {{ old('estado') == 'pendiente' ? 'selected' : '' }}>Pendiente</option>
                                        <option value="procesando" {{ old('estado') == 'procesando' ? 'selected' : '' }}>Procesando</option>
                                        <option value="completado" {{ old('estado') == 'completado' ? 'selected' : '' }}>Completado</option>
                                        <option value="cancelado" {{ old('estado') == 'cancelado' ? 'selected' : '' }}>Cancelado</option>
                                    </select>
                                    <label for="estado">
                                        <i class="fas fa-flag me-2"></i>Estado del Pedido
                                    </label>
                                    <i class="fas fa-flag form-icon"></i>
                                    <div class="form-text">Opcional - Por defecto será "Pendiente"</div>
                                    @error('estado')
                                        <div class="invalid-feedback d-block">
                                            <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                <!-- Total Preview -->
                                <div class="alert alert-info">
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-calculator me-3 fs-4"></i>
                                        <div>
                                            <h6 class="alert-heading mb-1">Total Calculado</h6>
                                            <p class="mb-0" id="total-preview">$0.00</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <a href="{{ route('clients.index') }}" class="btn btn-cancel me-md-2">
                                    <i class="fas fa-times me-1"></i>Cancelar
                                </a>
                                <button type="submit" class="btn btn-submit">
                                    <i class="fas fa-save me-1"></i>Crear Pedido
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Bootstrap form validation
        (function() {
            'use strict';
            window.addEventListener('load', function() {
                var forms = document.getElementsByClassName('needs-validation');
                var validation = Array.prototype.filter.call(forms, function(form) {
                    form.addEventListener('submit', function(event) {
                        if (form.checkValidity() === false) {
                            event.preventDefault();
                            event.stopPropagation();
                        }
                        form.classList.add('was-validated');
                    }, false);
                });
            }, false);
        })();

        // Real-time total calculation
        document.addEventListener('DOMContentLoaded', function() {
            const precioInput = document.getElementById('precio');
            const cantidadInput = document.getElementById('cantidad');
            const totalPreview = document.getElementById('total-preview');

            function calculateTotal() {
                const precio = parseFloat(precioInput.value) || 0;
                const cantidad = parseInt(cantidadInput.value) || 0;
                const total = precio * cantidad;
                totalPreview.textContent = '$' + total.toFixed(2);
            }

            precioInput.addEventListener('input', calculateTotal);
            cantidadInput.addEventListener('input', calculateTotal);
            
            // Initial calculation
            calculateTotal();

            // Auto-dismiss alerts after 5 seconds
            const alerts = document.querySelectorAll('.alert-dismissible');
            alerts.forEach(function(alert) {
                setTimeout(function() {
                    const bsAlert = new bootstrap.Alert(alert);
                    bsAlert.close();
                }, 5000);
            });
        });
    </script>
</body>

</html>
