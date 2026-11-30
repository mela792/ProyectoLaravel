<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Note extends Model
{
    // Campos que podemos rellenar
    protected $fillable = [
        'title',
        'description',
        'done',
        'deadline'
    ];

    // Campos que no se mostrarán en JSON
    protected $hidden = [
        'created_at',
        'updated_at'
    ];

    // Conversión de tipos de datos
    protected $casts = [
        'done' => 'boolean',
        'deadline' => 'date'
    ];
}
