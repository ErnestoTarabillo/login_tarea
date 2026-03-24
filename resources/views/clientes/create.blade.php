<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrar Cliente - Mi App</title>
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Iconos de Bootstrap -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body { background-color: #f0f2f5; }
        .card { border: none; border-radius: 15px; }
        .card-header { border-radius: 15px 15px 0 0 ! sentiment: !important; }
    </style>
</head>
<body>

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                
                <!-- Botón para volver al Dashboard -->
                <div class="mb-3">
                    <a href="{{ route('dashboard') }}" class="text-decoration-none text-muted">
                        <i class="bi bi-arrow-left"></i> Volver al Panel
                    </a>
                </div>

                <div class="card shadow-lg">
                    <div class="card-header bg-primary text-white p-4">
                        <h4 class="mb-0"><i class="bi bi-person-plus-fill"></i> Nuevo Cliente</h4>
                        <small>Completa los datos para guardar en la base de datos</small>
                    </div>
                    <div class="card-body p-4">
                        
                        <form action="{{ route('clientes.store') }}" method="POST">
                            @csrf <!-- TOKEN DE SEGURIDAD OBLIGATORIO -->

                            <div class="mb-3">
                                <label class="form-label font-weight-bold">Nombre Completo</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-person"></i></span>
                                    <input type="text" name="nombre" class="form-control" placeholder="Ej. Juan Pérez" required>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Teléfono / WhatsApp</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-telephone"></i></span>
                                    <input type="text" name="telefono" class="form-control" placeholder="Ej. +54 9 123 456" required>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Correo Electrónico</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                                    <input type="email" name="correo" class="form-control" placeholder="correo@ejemplo.com">
                                </div>
                            </div>

                            <hr class="my-4">

                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-primary btn-lg">
                                    <i class="bi bi-save"></i> Guardar Cliente
                                </button>
                            </div>
                        </form>

                    </div>
                </div>
                
                <p class="text-center mt-4 text-muted small">Conectado a la base de datos: <strong>proyecto</strong></p>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>