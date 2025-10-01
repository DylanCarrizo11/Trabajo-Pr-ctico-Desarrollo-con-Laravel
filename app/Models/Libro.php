<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Libro extends Model
{
    use HasFactory;

    // Nombre de la tabla (opcional si sigue convención)
    protected $table = 'libros';

    // Campos que se pueden asignar de manera masiva
    protected $fillable = [
        'titulo',
        'autor',
        'anio',
        'editorial',
    ];
}
