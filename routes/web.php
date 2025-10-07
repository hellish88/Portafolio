<?php

Route::get('/', ['as' => 'home', function(){

    //Agregamos la ruta (retorno) del archivo (vista)
  return view('home');
    

}]);


//Encerramos la funcion en corchetes [] 
//Para que en caso de que futuramente tengamos que cambiar el nombre de el apartado "Contacto"
//No tengamos que cambiar uno por uno, sino que ya con el alias se cambian todos
Route::get('contacto', ['as'=> 'contactos', function(){

    return "Sección de Contactos";

}]);


//Se le agrega signo ? al parametro para que no sea obligatorio y se añade Invitado por si no se conoce el nombre
Route::get('Saludo/{nombre?}', ['as' => 'saludos', function($nombre = 'Invitado'){ 

    //Distintas maneras de realizar el retorno de la vista

    //return view('saludos', ['nombre' => $nombre]);
    //return view('saludos')->with(['nombre' => $nombre]);
    return view('saludos', compact('nombre')); // De esta manera el codigo se ve mas limpio (mejor)

}])->where('nombre', "[A-Za-z]+"); //Esto es un requerimento para que solo se permitan letras mayusculas y minusculas