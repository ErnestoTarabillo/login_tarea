<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cliente extends Model
{
    // Esto le dice a Laravel qué campos puede llenar desde el formulario
    protected $fillable = ['nombre', 'telefono', 'correo'];
}