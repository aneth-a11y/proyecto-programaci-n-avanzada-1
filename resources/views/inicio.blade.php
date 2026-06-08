@extends('layouts.app')

@section('title', 'Inicio')

@section('content')

<section>
    //Información principal del estudiante
    <h1>{{ $nombre }} - Versión Mejorada</h1>
 
    //Datos académicos 
    <p>{{ $carrera }}</p>

    <p>{{ $semestre }}</p>

    <p>
        //Información del proyecto
        Proyecto Laravel {{ $año }}
    </p>
    <p>Proyecto actualizado con Git.</p>
    
    <h2>Bienvenido a mi perfil universitario</h2>
    <p>Proyecto desarrollado para Programación Avanzada.</p>

</section>

@endsection