<?php

use Illuminate\Support\Facades\Route;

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
