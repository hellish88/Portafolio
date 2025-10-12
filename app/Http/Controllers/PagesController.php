<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Foundation\Validation\ValidatesRequests;
use App\Http\Requests\CreateMessageRequest;

class PagesController extends Controller
{
    //Aqui crearemos los metodos que van a reemplazar a los que se encuentran en las rutas (en mi caso archivo "web")

    public function home()
    {

        return view('home');

    }


    public function contacto()
    {

        return view('contactos');
    }

    

     use ValidatesRequests; // <--- Esto permite usar $this->validate()

    //Llamamos la clase en el metodo mensaje
    public function mensajes(CreateMessageRequest $request)
    {

       return $request->all(); //Esto es para imprimir todos los resultados del formulario

       //Procesar los datos del usuario

       //Redirección

    }


    public function saludo($nombre = "Invitado")
    {

        $html = "<h2>Contenido html</h2>"; // Ingresado por formulario, ( ejemplo )
        $script = "<script>alert('Problema XSS - Cross Site Scripting!')</script>"; // Ingresado por formulario, (ejemplo)

        $consolas = [
          "Play Station 4",
          "Xbox One",
          "Wii U"

        ];

        //Distintas maneras de realizar el retorno de la vista

        //return view('saludos', ['nombre' => $nombre]);
        //return view('saludos')->with(['nombre' => $nombre]);
        return view('saludos', compact('nombre', 'html', 'script', 'consolas')); // De esta manera el codigo se ve mas limpio (mejor)

    }




}
