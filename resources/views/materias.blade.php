@extends('layouts.app')

@section('title', 'Materias')

@section('content')

<div class="tarjeta">

    <h1>Materias</h1>

    <table border="1" cellpadding="10" width="100%">

        <tr>
            <th>Código</th>
            <th>Nombre</th>
            <th>Créditos</th>
            <th>Nota</th>
        </tr>

        @foreach ($materias as $m)
            <tr style="background: {{ $m->getColorEstado() }}">
               <td>{{ $m->getCodigo() }}</td>
               <td>{{ $m->getNombre() }}</td>
               <td style="text-align:center;">{{ $m->getCreditos() }}</td>
               <td style="text-align:center; font-weight:bold;">{{ $m->getNota() }}</td>
               <td style="text-align:center; font-weight:bold;">{{ $m->getEstado() }}</td>
            </tr>
        @endforeach

    </table>

    <br>

    <p>
        <strong>Promedio:</strong>
        {{ $promedio }}
    </p>

    <p>
        <strong>Materias aprobadas:</strong>
        {{ $aprobadas }}
    </p>

</div>

@endsection