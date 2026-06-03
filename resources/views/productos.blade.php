@extends('layouts.app')

@section('title', 'Productos')

@section('content')

<h2>Lista de Productos</h2>

<table border="1" cellpadding="10">

    <thead>
        <tr>
            <th>Nombre</th>
            <th>Precio</th>
            <th>Categoría</th>
        </tr>
    </thead>

    <tbody>

        @foreach($productos as $producto)

        <tr>
            <td>{{ $producto['nombre'] }}</td>
            <td>Bs. {{ number_format($producto['precio'], 2) }}</td>
            <td>{{ $producto['categoria'] }}</td>
        </tr>

        @endforeach

    </tbody>

</table>

<h3>
    Precio promedio:
    Bs. {{ number_format($precioPromedio, 2) }}
</h3>

@endsection