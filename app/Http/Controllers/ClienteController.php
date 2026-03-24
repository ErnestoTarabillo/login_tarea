<?php

namespace App\Http\Controllers;

use App\Models\Cliente; // Importante para guardar datos
use App\Models\Producto;
use Illuminate\Http\Request;

class ClienteController extends Controller
{
    // 1. Mostrar la lista de clientes en el Dashboard
    public function dashboard()
    {
        // Obtenemos todos los clientes de la base de datos
        $clientes = Cliente::all();
        $productos = Producto::all();
        
        // Enviamos la variable $clientes a la vista dashboard.blade.php
        return view('dashboard', compact('clientes', 'productos'));
    }
    
    // 1. Mostrar el formulario de registro
    public function create()
    {
        return view('clientes.create');
    }

    // 2. Guardar los datos en la base de datos (XAMPP)
    public function store(Request $request)
    {
        // Validación básica
        $request->validate([
            'nombre' => 'required|string|max:255',
            'telefono' => 'required|string|max:20',
        ]);

        // Guardar en la tabla 'clientes'
        Cliente::create($request->all());

        // Redirigir al dashboard con un mensaje de éxito
        return redirect()->route('dashboard')->with('success', '¡Cliente registrado con éxito!');
    }   
}
