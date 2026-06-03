@extends('layouts.app')

@section('title', 'Sobre mí')

@section('content')

<section class="sobre-mi-contenedor">

    <!-- FOTO -->

    <div class="perfil-izquierda">

        <img src="{{ asset('img/foto.jpeg') }}"
             alt="Mi foto"
             class="foto-perfil">

    </div>

    <!-- INFORMACIÓN -->

    <div class="perfil-derecha">

        <h2 class="titulo-linea">
            Aneth Pamela
        </h2>

        <p>Ingeniería de Sistemas</p>

        <p>Sexto semestre</p>

        <br>

        <h3 class="titulo-linea">
            Habilidades
        </h3>

        @foreach($habilidades as $habilidad => $nivel)

            <div class="habilidad">

                <p>
                    {{ $habilidad }} - {{ $nivel }}%
                </p>

                <progress value="{{ $nivel }}"
                          max="100">
                </progress>

            </div>

        @endforeach

    </div>

</section>

@endsection