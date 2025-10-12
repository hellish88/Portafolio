@extends('layout')

@section('contenido')

<h1>Saludos, Joven {{ $nombre }} </h1>

<ul>
	@forelse($consolas as $consola)
		<li>{{ $consola }}</li>
	@empty
		<p>No hay consolas disponibles</p>
	@endforelse
</ul>

@stop
	