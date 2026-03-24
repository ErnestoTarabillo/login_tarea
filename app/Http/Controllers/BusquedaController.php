<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Models\Producto;
use Illuminate\Http\Request;

class BusquedaController extends Controller
{
    public function buscarClientes(Request $request)
    {
        $query = $request->input('query');
        $criterio = $request->input('criterio');

        if (empty($query)) {
            return response()->json(['error' => 'El campo de búsqueda no puede estar vacío'], 422);
        }

        $clientes = Cliente::query();

        if ($criterio === 'exacta') {
            $clientes->where('nombre', $query)
                     ->orWhere('correo', $query);
        } elseif ($criterio === 'ambos') {
             $clientes->where(function($q) use ($query) {
                $q->where('nombre', 'LIKE', "%{$query}%")
                  ->orWhere('correo', 'LIKE', "%{$query}%");
             });
        } else {
            // Parcial (default) en Nombre
            $clientes->where('nombre', 'LIKE', "%{$query}%");
        }

        return response()->json($clientes->get());
    }

    public function buscarProductos(Request $request)
    {
        $query = $request->input('query');
        $criterio = $request->input('criterio');

        if (empty($query)) {
            return response()->json(['error' => 'El campo de búsqueda no puede estar vacío'], 422);
        }

        $productos = Producto::query();

        if ($criterio === 'exacta') {
            $productos->where('nombre', $query);
        } else {
            // Parcial
            $productos->where('nombre', 'LIKE', "%{$query}%");
        }

        return response()->json($productos->get());
    }
}