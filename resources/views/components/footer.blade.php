<div class="footer-items">
    <div class="footer-item">
        <h2 class="footer-heading">Restaurante chino</h2>

        <form action="{{ route('newsletter.store') }}" method="POST">
            @csrf

            <h5>¡Inscribete a nuestro boletín de noticias!</h5>

            <label for="email" class="form-label">Correo electronico</label>
            <div class="input-group">
                <input name="email" id="email" class="form-control" placeholder="correo@correo.com" type="text">
                <button class="btn btn-success" type="submit"><span class="fa-solid fa-paper-plane"></span></button>
            </div>
        </form>

        @error('email')
            <p class="fw-bold mb-0">{{ $message }}</p>
        @enderror

        @if (Session::get('newsletter-success'))
            @php $message = Session::get('newsletter-success') @endphp
            <p class="fw-bold">{{ $message }}</p>
        @endif
    </div>
    <div class="footer-item">
        <h2>Paginas</h2>
        <ul>
            <li>
                <a class="footer-link" href="{{ route('index') }}">Inicio</a>
            </li>
            <li>
                <a class="footer-link" href="{{ route('menu') }}">Menú</a>
            </li>
            <li>
                <a class="footer-link" href="#">Sobre nosotros</a>
            </li>
        </ul>

        <h2>Nuestras redes sociales</h2>

        <div>
            <a href="#" class="footer-link fs-4"><span class="fa-brands fa-facebook"></span></a>
            <a href="#" class="footer-link fs-4"><span class="fa-brands fa-youtube"></span></a>
            <a href="#" class="footer-link fs-4"><span class="fa-brands fa-instagram"></span></a>
            <a href="#" class="footer-link fs-4"><span class="fa-brands fa-x-twitter"></span></a>
            <a href="#" class="footer-link fs-4"><span class="fa-brands fa-tiktok"></span></a>
        </div>
    </div>
    <div class="footer-item">
        <h2>Contacto</h2>

        <address>
            <span class="fa-solid fa-phone"></span> +57 (601) 123 4567<br>
            <span class="fa-solid fa-location-dot"></span> Ubicacion: Calle 01 A 01A 01<br>
            Bogota, Colombia<br>
            <span class="fa-solid fa-envelope"></span> Correo: <a href="mailto:webmaster@example.com"
                class="footer-link">comidachina23@example.com</a><br>
        </address>

        <h2>Horario de atención</h2>
        <p>Lunes a viernes: 8:00 AM - 11:00 PM</p>
        <p>Sabados, Domingos y Festivos: 10:00 AM - 10:00 PM</p>
    </div>
</div>
