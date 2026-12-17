<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RecursoController;

Route::view('/', 'landing.index')->name('index');
Route::view('/about', 'landing.about')->name('about');
Route::view('/contact', 'landing.contact')->name('contact');
Route::view('/services', 'landing.services')->name('services');

//nuevo crear nota
Route::get('/crear-nota', function () {
    $note = new \App\Models\Note();
    $note->title = 'Mi primera nota';
    $note->description = 'Descripción de la nota';
    $note->done = false;
    $note->save();

    return 'Nota creada';
});


Route::get('/eliminar-nota', function () {
    $note = \App\Models\Note::first();

    if ($note) {
        $note->delete();
        return 'Nota eliminada con éxito';
    }

    return 'No hay notas para eliminar';
});

Route::get('/crear-empleado', function () {
    $empleado = new \App\Models\Employee();

    $empleado->emp_id = 1;
    $empleado->emp_firstname = 'Ana';
    $empleado->emp_lastname = 'García';
    $empleado->emp_birth_date = '1998-05-15';
    $empleado->emp_hire_date = '2024-09-01';
    $empleado->salary = 1800.50;

    $empleado->save();

    return 'Empleado creado correctamente';
});

// Rutas para el controlador de usuarios
Route::get('/usuarios', [\App\Http\Controllers\UserController::class, 'index']);


Route::get('/filter', [\App\Http\Controllers\UserController::class, 'filter']);

// Ruta para crear los usuarios de prueba
//Route::get('/crear-usuarios', [\App\Http\Controllers\UserController::class, 'create']);

// Rutas para los recursos
Route::get('/recursos', [RecursoController::class, 'index'])->name('recursos.index');
Route::get('/recursos/create/{id}', [RecursoController::class, 'createForUser'])->name('recursos.createForUser');

Route::get('/usersWithResources', [\App\Http\Controllers\UserController::class, 'usersWithResources'])->name('users.withResources');

// Actividad 5: listados de empleados

Route::get('/employees/by-id', [\App\Http\Controllers\EmployeeController::class, 'byId'])
    ->name('employees.byId');

Route::get('/employees/by-lastname', [\App\Http\Controllers\EmployeeController::class, 'byLastName'])
    ->name('employees.byLastName');

Route::get('/employees/filter-letter', [\App\Http\Controllers\EmployeeController::class, 'lastNameStartsWith'])
    ->name('employees.starts');

Route::get('/employees/filter-year', [\App\Http\Controllers\EmployeeController::class, 'bornIn'])
    ->name('employees.born');

// Tema 6: Listado de notas
Route::get('/notes', [\App\Http\Controllers\NoteController::class, 'index'])
    ->name('notes.index');

// Mostrar el formulario para crear una nota
Route::get('/notes/create', [\App\Http\Controllers\NoteController::class, 'create'])
    ->name('notes.create');

// Guardar una nota nueva
Route::post('/notes', [\App\Http\Controllers\NoteController::class, 'store'])
    ->name('notes.store');

// Mostrar el formulario de edición de una nota
Route::get('/notes/{id}/edit', [\App\Http\Controllers\NoteController::class, 'edit'])
    ->name('notes.edit');

// Actualizar una nota existente
Route::put('/notes/{id}', [\App\Http\Controllers\NoteController::class, 'update'])
    ->name('notes.update');
// Eliminar una nota
Route::delete('/notes/{id}', [\App\Http\Controllers\NoteController::class, 'destroy'])
    ->name('notes.destroy');
// Mostrar los detalles de una nota
Route::get('/notes/{id}', [\App\Http\Controllers\NoteController::class, 'show'])
    ->name('notes.show');
// Actividad 6.2 - CRUD de Productos
Route::resource('products', \App\Http\Controllers\ProductController::class)
    ->names('product');