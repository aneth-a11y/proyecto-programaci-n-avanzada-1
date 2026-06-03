@extends('layouts.app')

@section('title', 'Contacto')

@section('content')

<div class="tarjeta">

    <h1>Contacto</h1>

    {{-- Mensaje de éxito --}}
    @if(session('exito'))
        <div style="color:green;">
            {{ session('exito') }}
        </div>
    @endif

    {{-- Errores generales --}}
    @if ($errors->any())
        <div style="color:red;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="/contacto">

        @csrf

        <input type="text" name="nombre" placeholder="Nombre">
        @error('nombre')
            <div style="color:red;">{{ $message }}</div>
        @enderror

        <br><br>

        <input type="email" name="email" placeholder="Correo">
        @error('email')
            <div style="color:red;">{{ $message }}</div>
        @enderror

        <br><br>

        <textarea name="mensaje" placeholder="Mensaje"></textarea>
        @error('mensaje')
            <div style="color:red;">{{ $message }}</div>
        @enderror

        <br><br>

        <button type="submit">
            Enviar
        </button>

    </form>

</div>

@endsection