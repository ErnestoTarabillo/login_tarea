<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Mi App</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
        <div class="container">
            <a class="navbar-brand" href="{{ route('dashboard') }}">
                <svg class="d-inline-block align-text-top" width="30" height="30" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12 2L2 7V17L12 22L22 17V7L12 2ZM12 12.33L19.97 8L12 4.67L4.03 8L12 12.33Z" fill="#0d6efd"/></svg>
                Mi App
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('dashboard') }}">Clientes</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('productos.index') }}">Productos</a>
                    </li>
                </ul>
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            {{ Auth::user()->name }}
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                            <li><a class="dropdown-item" href="#">Mi Perfil</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button class="dropdown-item" type="submit">Cerrar Sesión</button>
                                </form>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    <main class="container mt-5">
        <!-- Mensaje de éxito al guardar -->
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="bg-light p-5 rounded shadow-sm">
            <h1>¡Bienvenido, {{ Auth::user()->name }}!</h1>
            <p class="lead">Desde aquí puedes gestionar tus clientes de manera rápida y sencilla.</p>
            
            <!-- BOTÓN NUEVO -->
            <a class="btn btn-lg btn-success" href="{{ route('clientes.create') }}" role="button">
                <i class="bi bi-person-plus"></i> + Registrar Nuevo Cliente
            </a>

            <hr class="my-5">

            <!-- SECCIÓN CLIENTES -->
            <h3 class="mb-4">Lista de Clientes</h3>
            
            <!-- Buscador Clientes -->
            <div class="row g-2 mb-4 align-items-center">
                <div class="col-md-4">
                    <input type="text" id="cliente-search-input" class="form-control" placeholder="Buscar por nombre o correo...">
                    <div class="invalid-feedback" id="cliente-error">El campo no puede estar vacío.</div>
                </div>
                <div class="col-md-3">
                    <select id="cliente-search-type" class="form-select">
                        <option value="parcial">Búsqueda parcial (Nombre)</option>
                        <option value="exacta">Búsqueda exacta (Nombre/Correo)</option>
                        <option value="ambos">Ambos campos (Parcial)</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button class="btn btn-primary w-100" onclick="buscarClientes()">Buscar</button>
                </div>
                <div class="col-md-3 text-end">
                    <button class="btn btn-outline-secondary" onclick="toggleView('clientes')">
                        <span id="clientes-view-label">Ver como Cards</span>
                    </button>
                </div>
            </div>

            <!-- Tabla Clientes -->
            <div id="clientes-container-table">
                <div class="table-responsive">
                    <table class="table table-striped table-hover bg-white shadow-sm rounded">
                        <thead class="table-dark">
                            <tr>
                                <th>Nombre</th>
                                <th>Teléfono</th>
                                <th>Correo</th>
                            </tr>
                        </thead>
                        <tbody id="clientes-tbody">
                            @foreach ($clientes as $cliente)
                                <tr>
                                    <td>{{ $cliente->nombre }}</td>
                                    <td>{{ $cliente->telefono }}</td>
                                    <td>{{ $cliente->correo }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Cards Clientes (Oculto por defecto) -->
            <div id="clientes-container-cards" class="d-none">
                <div class="row g-3" id="clientes-cards-row">
                    @foreach ($clientes as $cliente)
                        <div class="col-md-4">
                            <div class="card h-100 shadow-sm">
                                <div class="card-body">
                                    <h5 class="card-title">{{ $cliente->nombre }}</h5>
                                    <p class="card-text">
                                        <strong>Tel:</strong> {{ $cliente->telefono }}<br>
                                        <strong>Correo:</strong> {{ $cliente->correo }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <hr class="my-5">

            <!-- SECCIÓN PRODUCTOS -->
            <h3 class="mb-4">Inventario de Productos</h3>

            <!-- Buscador Productos -->
            <div class="row g-2 mb-4 align-items-center">
                <div class="col-md-5">
                    <input type="text" id="producto-search-input" class="form-control" placeholder="Buscar producto por nombre...">
                    <div class="invalid-feedback" id="producto-error">El campo no puede estar vacío.</div>
                </div>
                <div class="col-md-3">
                    <select id="producto-search-type" class="form-select">
                        <option value="parcial">Búsqueda parcial</option>
                        <option value="exacta">Búsqueda exacta</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button class="btn btn-primary w-100" onclick="buscarProductos()">Buscar</button>
                </div>
                <div class="col-md-2 text-end">
                    <button class="btn btn-outline-secondary" onclick="toggleView('productos')">
                        <span id="productos-view-label">Ver como Cards</span>
                    </button>
                </div>
            </div>

            <!-- Tabla Productos -->
            <div id="productos-container-table" class="table-responsive">
                <table class="table table-bordered table-hover bg-white shadow-sm rounded">
                    <thead class="table-dark">
                        <tr>
                            <th>Nombre</th>
                            <th>Precio</th>
                            <th>Stock</th>
                        </tr>
                    </thead>
                    <tbody id="productos-tbody">
                        @forelse ($productos as $producto)
                            <tr>
                                <td>{{ $producto->nombre }}</td>
                                <td>${{ number_format($producto->precio, 2) }}</td>
                                <td>{{ $producto->stock }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="text-center">No hay productos registrados.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Cards Productos (Oculto por defecto) -->
            <div id="productos-container-cards" class="d-none">
                <div class="row g-3" id="productos-cards-row">
                    @forelse ($productos as $producto)
                        <div class="col-md-4">
                            <div class="card h-100 shadow-sm border-primary">
                                <div class="card-body">
                                    <h5 class="card-title text-primary">{{ $producto->nombre }}</h5>
                                    <p class="card-text">{{ $producto->descripcion }}</p>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="badge bg-success fs-6">${{ number_format($producto->precio, 2) }}</span>
                                        <span class="badge bg-secondary">Stock: {{ $producto->stock }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12 text-center">No hay productos registrados.</div>
                    @endforelse
                </div>
            </div>

        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
    // Función auxiliar para mostrar/ocultar vistas
    function toggleView(type) {
        const tableDiv = document.getElementById(type + '-container-table');
        const cardsDiv = document.getElementById(type + '-container-cards');
        const label = document.getElementById(type + '-view-label');
        
        if (tableDiv.classList.contains('d-none')) {
            tableDiv.classList.remove('d-none');
            cardsDiv.classList.add('d-none');
            label.innerText = 'Ver como Cards';
        } else {
            tableDiv.classList.add('d-none');
            cardsDiv.classList.remove('d-none');
            label.innerText = 'Ver como Tabla';
        }
    }

    // Búsqueda AJAX Clientes
    async function buscarClientes() {
        const query = document.getElementById('cliente-search-input').value.trim();
        const criterio = document.getElementById('cliente-search-type').value;
        const errorDiv = document.getElementById('cliente-error');
        const input = document.getElementById('cliente-search-input');

        if(!query) {
            input.classList.add('is-invalid');
            errorDiv.style.display = 'block';
            return;
        }
        input.classList.remove('is-invalid');
        errorDiv.style.display = 'none';

        try {
            const res = await fetch(`{{ route('buscar.clientes') }}?query=${encodeURIComponent(query)}&criterio=${criterio}`);
            const data = await res.json();
            
            // Actualizar Tabla
            const tbody = document.getElementById('clientes-tbody');
            tbody.innerHTML = '';
            if(data.length === 0) {
                tbody.innerHTML = '<tr><td colspan="3" class="text-center">No se encontraron clientes</td></tr>';
            } else {
                data.forEach(c => {
                    tbody.innerHTML += `<tr><td>${c.nombre}</td><td>${c.telefono}</td><td>${c.correo || ''}</td></tr>`;
                });
            }

            // Actualizar Cards
            const cardRow = document.getElementById('clientes-cards-row');
            cardRow.innerHTML = '';
            if(data.length === 0) {
                cardRow.innerHTML = '<div class="col-12 text-center">No se encontraron clientes</div>';
            } else {
                data.forEach(c => {
                    cardRow.innerHTML += `
                        <div class="col-md-4">
                            <div class="card h-100 shadow-sm">
                                <div class="card-body">
                                    <h5 class="card-title">${c.nombre}</h5>
                                    <p class="card-text">
                                        <strong>Tel:</strong> ${c.telefono}<br>
                                        <strong>Correo:</strong> ${c.correo || ''}
                                    </p>
                                </div>
                            </div>
                        </div>`;
                });
            }
        } catch(e) { console.error(e); }
    }

    // Búsqueda AJAX Productos
    async function buscarProductos() {
        const query = document.getElementById('producto-search-input').value.trim();
        const criterio = document.getElementById('producto-search-type').value;
        const errorDiv = document.getElementById('producto-error');
        const input = document.getElementById('producto-search-input');

        if(!query) {
            input.classList.add('is-invalid');
            errorDiv.style.display = 'block';
            return;
        }
        input.classList.remove('is-invalid');
        errorDiv.style.display = 'none';

        try {
            const res = await fetch(`{{ route('buscar.productos') }}?query=${encodeURIComponent(query)}&criterio=${criterio}`);
            const data = await res.json();
            
            // Actualizar Tabla
            const tbody = document.getElementById('productos-tbody');
            tbody.innerHTML = '';
            if(data.length === 0) {
                tbody.innerHTML = '<tr><td colspan="3" class="text-center">No se encontraron productos</td></tr>';
            } else {
                data.forEach(p => {
                    tbody.innerHTML += `<tr><td>${p.nombre}</td><td>$${parseFloat(p.precio).toFixed(2)}</td><td>${p.stock}</td></tr>`;
                });
            }

            // Actualizar Cards
            const cardRow = document.getElementById('productos-cards-row');
            cardRow.innerHTML = '';
            if(data.length === 0) {
                cardRow.innerHTML = '<div class="col-12 text-center">No se encontraron productos</div>';
            } else {
                data.forEach(p => {
                    cardRow.innerHTML += `
                        <div class="col-md-4">
                            <div class="card h-100 shadow-sm border-primary">
                                <div class="card-body">
                                    <h5 class="card-title text-primary">${p.nombre}</h5>
                                    <p class="card-text">${p.descripcion || ''}</p>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="badge bg-success fs-6">$${parseFloat(p.precio).toFixed(2)}</span>
                                        <span class="badge bg-secondary">Stock: ${p.stock}</span>
                                    </div>
                                </div>
                            </div>
                        </div>`;
                });
            }
        } catch(e) { console.error(e); }
    }
    </script>
</body>
</html>