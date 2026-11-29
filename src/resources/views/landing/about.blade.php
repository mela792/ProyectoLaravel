@extends('landing.layouts.landing')

@section('title', 'Sobre nosotros - ViajaMundo')

@section('header')
    <h1>Sobre nosotros</h1>
@endsection

@section('content')

<section class="sobre-nosotros">

    <!-- PRESENTACIÓN -->
    <div class="sobre-intro">
        <h2>Conoce ViajaMundo ✈️</h2>

        <p>
            ViajaMundo es una agencia de viajes creada
            para ayudar a las personas a descubrir
            nuevos destinos y vivir experiencias inolvidables.
        </p>

        <p>
            Queremos que organizar unas vacaciones sea
            fácil, cómodo y emocionante.
        </p>
    </div>

    <!-- MISIÓN -->
    <div class="sobre-mision">
        <h2>Nuestra misión 🌍</h2>

        <p>
            Nuestra misión es ofrecer viajes adaptados
            a diferentes gustos y presupuestos,
            ayudando a cada viajero a encontrar
            su próxima aventura.
        </p>
    </div>

    <!-- QUÉ OFRECEMOS -->
    <h2 class="sobre-titulo">¿Qué ofrecemos?</h2>

    <div class="sobre-tarjetas">

        <div class="sobre-card">
            <span>✈️</span>
            <h3>Destinos increíbles</h3>
            <p>
                Descubre ciudades y lugares
                maravillosos para tus vacaciones.
            </p>
        </div>

        <div class="sobre-card">
            <span>💙</span>
            <h3>Atención personalizada</h3>
            <p>
                Te ayudamos a encontrar
                el viaje que mejor se adapte a ti.
            </p>
        </div>

        <div class="sobre-card">
            <span>🌎</span>
            <h3>Experiencias únicas</h3>
            <p>
                Queremos que cada viaje se convierta
                en un recuerdo especial.
            </p>
        </div>

    </div>

    <!-- AUTORÍA -->
    <div class="sobre-autora">
        <h2>Detrás de ViajaMundo</h2>

        <p>
            ViajaMundo es un proyecto web desarrollado
            por Yance como parte de una actividad
            de Laravel y Blade.
        </p>
    </div>

</section>

@endsection
