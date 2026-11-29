<footer class="footer">

    <div class="footer-contenido">

        <div class="footer-columna">
            <h3>✈ ViajaMundo</h3>
            <p>
                Descubre nuevos destinos y vive
                experiencias inolvidables con nosotros.
            </p>
        </div>

        <div class="footer-columna">
            <h3>Enlaces rápidos</h3>

            <a href="{{ route('index') }}">Inicio</a>
            <a href="{{ route('about') }}">Sobre nosotros</a>
            <a href="{{ route('services') }}">Servicios</a>
            <a href="{{ route('contact') }}">Contacto</a>
        </div>

        <div class="footer-columna">
            <h3>Síguenos</h3>

            <a href="https://www.instagram.com/"
               target="_blank" rel="noopener noreferrer">
                Instagram
            </a>

            <a href="https://www.facebook.com/"
               target="_blank" rel="noopener noreferrer">
                Facebook
            </a>

            <a href="https://www.tiktok.com/"
               target="_blank" rel="noopener noreferrer">
                TikTok
            </a>
        </div>

    </div>

    <div class="footer-inferior">
        <p>
            © {{ date('Y') }} ViajaMundo |
            Proyecto desarrollado por Yance
        </p>
    </div>

</footer>
