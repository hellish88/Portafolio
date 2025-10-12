<?php

use App\Http\Controllers\PagesController;

Route::get('/', [PagesController::class, 'home'])->name('home');


Route::get('contacto', [PagesController::class, 'contacto'])->name('contactos');
Route::post('contactos', [PagesController::class, 'mensajes']);



//Se le agrega signo ? al parametro para que no sea obligatorio y se añade Invitado por si no se conoce el nombre
Route::get('Saludo/{nombre?}', [PagesController::class, 'saludos'])
    ->name('saludos')
    ->where('nombre', "[A-Za-z]+"); //Esto es un requerimento para que solo se permitan letras mayusculas y minusculas

