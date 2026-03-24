<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Productos</title>
    <!-- Usamos el CDN de Tailwind para que se vea bien de inmediato -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-8">

    <div class="max-w-6xl mx-auto bg-white p-6 rounded-lg shadow-md">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-gray-800">Inventario de Productos</h1>
            <a href="{{ route('productos.create') }}" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded shadow">
                + Nuevo Producto
            </a>
        </div>

        <!-- Mensaje de éxito -->
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        <table class="w-full border-collapse bg-white">
            <thead>
                <tr class="bg-gray-200 text-gray-700">
                    <th class="border p-3 text-left">ID</th>
                    <th class="border p-3 text-left">Nombre</th>
                    <th class="border p-3 text-left">Precio</th>
                    <th class="border p-3 text-left">Stock</th>
                    <th class="border p-3 text-center">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($productos as $producto)
                    <tr class="hover:bg-gray-50">
                        <td class="border p-3">{{ $producto->id }}</td>
                        <td class="border p-3 font-semibold">{{ $producto->nombre }}</td>
                        <td class="border p-3 text-green-600">${{ number_format($producto->precio, 2) }}</td>
                        <td class="border p-3">{{ $producto->stock }} unidades</td>
                        <td class="border p-3 text-center flex justify-center gap-2">
                            <!-- Botón Editar -->
                            <a href="{{ route('productos.edit', $producto) }}" class="text-blue-500 hover:underline">Editar</a>

                            <!-- Botón Eliminar con formulario (necesario para seguridad) -->
                            <form action="{{ route('productos.destroy', $producto) }}" method="POST" onsubmit="return confirm('¿Estás seguro?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-500 hover:underline">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="p-4 text-center text-gray-500">No hay productos registrados.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</body>
</html>