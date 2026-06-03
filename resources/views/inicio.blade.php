@extends('layouts.app')

@section('title', 'Inicio')

@section('content')

<section>

    <h1>{{ $nombre }} - Versión Mejorada</h1>

    <p>{{ $carrera }}</p>

    <p>{{ $semestre }}</p>

    <p>
        Proyecto Laravel {{ $año }}
    </p>
    <p>Proyecto actualizado con Git.</p>

</section>

@endsection