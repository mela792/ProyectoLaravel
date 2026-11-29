@extends('landing.layouts.landing')

@section('title', 'Inicio - Agencia de Viajes')

@section('header')
    <h1>Agencia de Viajes</h1>
@endsection

@section('content')

    <section class="inicio">
        <h2>Descubre el mundo con nosotros</h2>

        <p>
            En nuestra agencia de viajes te ayudamos
            a descubrir nuevos destinos y vivir
            experiencias inolvidables.
        </p>

        
        <img
            src="{{ asset('images/Portada.jpg') }}"
            alt="Imagen de portada de ViajaMundo"
            class="imagen-portada"
        >


        <p>
            Explora nuestros destinos y encuentra
            tu próxima aventura.
        </p>

        <a href="{{ url('/services') }}" class="boton-viajes">
            Ver nuestros destinos
        </a>
    </section>

@endsection
