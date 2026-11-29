@extends('landing.layouts.landing')

@section('title', 'Servicios - Agencia de Viajes')

@section('header')
    <h1>Nuestros destinos</h1>
@endsection

@section('content')

    <h2>Descubre nuestros viajes</h2>

    <p>
        En nuestra agencia de viajes ofrecemos
        diferentes destinos para disfrutar de
        unas vacaciones inolvidables.
    </p>

    <div class="contenedor-tarjetas">

        <x-card
            ciudad="París"
            imagen="https://images.unsplash.com/photo-1502602898657-3e91760cbb34"
            precio="650"
            duracion="5"
            descripcion="Descubre la Torre Eiffel y los lugares más bonitos de París."
            enlace="https://www.france.fr/es/"
        />

        <x-card
            ciudad="Roma"
            imagen="https://images.unsplash.com/photo-1552832230-c0197dd311b5"
            precio="550"
            duracion="4"
            descripcion="Visita el Coliseo y disfruta de la historia y gastronomía italiana."
            enlace="https://www.italia.it/es"
        />

        <x-card
            ciudad="Nueva York"
            imagen="https://images.unsplash.com/photo-1485871981521-5b1fd3805eee"
            precio="1200"
            duracion="7"
            descripcion="Conoce Times Square, Central Park y los rascacielos de Nueva York."
            enlace="https://www.nyctourism.com/"
        />

    </div>

@endsection
