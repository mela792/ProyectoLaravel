@extends('landing.layouts.landing')

@section('title', 'Contacto - ViajaMundo')

@section('header')
    <h1>Contacto</h1>
@endsection

@section('content')

<section class="contacto-moderno">

    <div class="contacto-intro">
        <h2>¡Hablemos de tu próximo viaje! ✈️</h2>
        <p>
            ¿Tienes alguna pregunta o necesitas ayuda?
            En ViajaMundo estamos aquí para ayudarte
            a planificar tu próxima aventura.
        </p>
    </div>

    <div class="contacto-grid">

        <!-- FORMULARIO -->
        <div class="contacto-caja">

            <h3>Envíanos un mensaje</h3>
            <p>Completa el formulario y contacta con nosotros.</p>

            <form class="formulario-moderno">

                <label for="nombre">Nombre completo</label>
                <input type="text" id="nombre" name="nombre"
                       placeholder="Tu nombre" required>

                <label for="email">Correo electrónico</label>
                <input type="email" id="email" name="email"
                       placeholder="ejemplo@correo.com" required>

                <label for="asunto">Asunto</label>
                <select id="asunto" name="asunto">
                    <option>Información sobre viajes</option>
                    <option>Reservas</option>
                    <option>Precios y ofertas</option>
                    <option>Otras consultas</option>
                </select>

                <label for="mensaje">Tu mensaje</label>
                <textarea id="mensaje" name="mensaje"
                          rows="5"
                          placeholder="Cuéntanos qué necesitas..."
                          required></textarea>

                <button type="button">
                    Enviar mensaje ✈
                </button>

            </form>

        </div>

        <!-- INFORMACIÓN Y REDES SOCIALES -->
        <div class="contacto-caja">

            <h3>Conecta con nosotros 🌍</h3>

            <p>
                Síguenos en nuestras redes sociales
                y descubre nuevos destinos.
            </p>

            <div class="redes-sociales">

                <a href="https://www.instagram.com/"
                   target="_blank" rel="noopener noreferrer">
                    📸 Instagram
                </a>

                <a href="https://www.facebook.com/"
                   target="_blank" rel="noopener noreferrer">
                    🌐 Facebook
                </a>

                <a href="https://www.tiktok.com/"
                   target="_blank" rel="noopener noreferrer">
                    🎵 TikTok
                </a>

            </div>

            <h3>Información de contacto</h3>

            <p>📍 Valencia, España</p>
            <p>📧 info@viajamundo.com</p>
            <p>📞 960 000 000</p>

            <div class="contacto-personal">
                <h3>ViajaMundo · Yance</h3>
                <p>
                    Una agencia de viajes creada
                    con ilusión para descubrir
                    nuevos lugares y experiencias.
                </p>
            </div>

        </div>

    </div>

    <!-- MAPA -->
    <div class="contacto-mapa">
        <h2>¿Dónde estamos?</h2>
        <p>Nos encontramos en Valencia, España.</p>

        <iframe
            src="https://www.google.com/maps?q=Valencia,España&output=embed"
            title="Ubicación de ViajaMundo en Valencia"
            loading="lazy">
        </iframe>
    </div>

</section>

@endsection
