@props(['webpageroute' => NULL])

@php
    $linkStyles = [
        'index' => 'nav-link',
        'menu' => 'nav-link',
        'about_us' => 'nav-link',
        'reservations' => 'nav-link'
    ];
    
    if($webpageroute){
        $linkStyles[$webpageroute] = $linkStyles[$webpageroute] . ' active';
    }
@endphp

<nav class="navbar navbar-expand-sm bg-body-tertiary px-3">
    <div class="container-fluid">
        <div class="navbar-brand mb-0 h1 fw-bold">Restaurante Chino</div>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
            data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
            aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="{{ $linkStyles['index'] }}" href="{{ route('index') }}">Inicio</a>
                </li>
                <li class="nav-item">
                    <a class="{{ $linkStyles['menu'] }}" href="{{ route('menu') }}">Menú</a>
                </li>
                <li class="nav-item">
                    <a class="{{ $linkStyles['about_us'] }}" href="{{ route('about_us') }}">Sobre nosotros</a>
                </li>
                <li class="nav-item">
                    <a class="{{ $linkStyles['reservations'] }}" href="{{ route('reservations.index') }}">Reservaciones</a>
                </li>
            </ul>
        </div>
    </div>
</nav>