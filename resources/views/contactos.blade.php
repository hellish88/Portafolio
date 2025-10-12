@extends('layout')

@section('contenido')

<h1>Contactos</h1>

<!-- Creamos un Formulario-->

<h2>Escribeme</h2>
<form method="POST" action="contactos">

	<p><label for="nombre">

		Nombre

		<input type="text" name="nombre" value="{{ old('nombre') }}"> <!-- validacion old para que se mantenga el nombre-->
		{!! $errors->first('nombre', '<span class=error>:message</span>') !!} 
		<!-- Este objeto contiene los errores de validacion ademas ponemos el error en rojo de acuerdo al estilo css que hemos implementado-->
	</label><p>

	<p><label for="email">

		Email
		<input type="email" name="email" value="{{ old('email') }}">
		{!! $errors->first('email', '<span class=error>:message</span>') !!} 
		<!-- Este objeto contiene los errores de validacion ademas ponemos el error en rojo de acuerdo al estilo css que hemos implementado-->

	</label><p>

	<p><label for="mensaje">

		Mensaje

		<textarea name="mensaje">{{ old('mensaje') }}</textarea>
		{!! $errors->first('mensaje', '<span class=error>:message</span>') !!} 
		<!-- Este objeto contiene los errores de validacion ademas ponemos el error en rojo de acuerdo al estilo css que hemos implementado-->
		
	</label><p>

	<input type="submit" value="Enviar">

</form>

@stop