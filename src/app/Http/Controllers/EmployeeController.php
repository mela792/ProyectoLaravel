<?php

namespace App\Http\Controllers;

use App\Models\Employee;

class EmployeeController extends Controller
{
    // Listado ordenado por ID
    public function byId()
    {
        $employees = Employee::orderBy('emp_id', 'asc')->get();

        return view('employees.index', compact('employees'));
    }

    // Listado ordenado por apellidos y nombre
    public function byLastName()
    {
        $employees = Employee::orderBy('emp_lastname', 'asc')
            ->orderBy('emp_firstname', 'asc')
            ->get();

        return view('employees.index', compact('employees'));
    }

    // Apellidos que empiezan por A
    public function lastNameStartsWith()
    {
        $employees = Employee::where('emp_lastname', 'like', 'A%')
            ->orderBy('emp_lastname', 'asc')
            ->get();

        return view('employees.index', compact('employees'));
    }

    // Empleados nacidos en 1990
    public function bornIn()
    {
        $employees = Employee::whereYear('emp_birth_date', 1990)
            ->orderBy('emp_lastname', 'asc')
            ->get();

        return view('employees.index', compact('employees'));
    }
}
