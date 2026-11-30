<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    // Nombre de la tabla
    protected $table = 'employees';

    // Clave primaria
    protected $primaryKey = 'emp_id';

    // La clave primaria no es autoincremental
    public $incrementing = false;

    // Tipo de dato de la clave primaria
    protected $keyType = 'int';

    // Campos que podemos rellenar
    protected $fillable = [
        'emp_id',
        'emp_firstname',
        'emp_lastname',
        'emp_birth_date',
        'emp_hire_date',
        'salary'
    ];
}
