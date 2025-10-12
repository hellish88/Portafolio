<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">

	<style>
		
		.active{
			text-decoration: none;
			color: rgb(19,38,82); 
			font-weight: bold;
  			border-bottom: 2px solid rgb(19, 38, 82);
		}

		.error{
			color: red;
			font-size: 12px;
		}

	</style>

	<title>Mi Portafolio</title>
</head>
<body>
	<header>

		<?php function activeMenu($url){

			return request() -> is($url) ? 'active' : '';

		} ?>

		<nav>
			
			<a class="{{ activeMenu('/') }}" href="{{ route('home') }}">Inicio</a>

			<a class="{{ activeMenu('Saludo*')  }}" href="{{ route('saludos') }}">Saludo</a>

			<a class="{{ activeMenu('contacto') }}" href="{{ route('contactos') }}">Contacto</a>

		</nav>
		
	</header>
	@yield('contenido')
	<footer>Copyright © Hellish {{ date ('Y') }}</footer>

</body>
</html>