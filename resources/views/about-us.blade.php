@php
    $webpageroute = 'about_us';
@endphp

@extends('layouts.webpage')

@section('title', 'Restaurante Chino - Inicio')

@section('main')
    <section class="main-section">
        <div class="main-section-content">
            <h1 class="main-header">¡Bienvenido a nuestro restaurante chino!</h1>
            <p class="main-parragraph">Aqui puedes encontrar platos deliciosos de la cultura china.</p>
            <a class="btn btn-primary mt-3" href="{{ route('index') }}">Haz tu reservación.</a>
        </div>
    </section>

    <x-img-section img="{{ asset('assets/img/rollitos_primavera.webp') }}" imgalt="Rollitos de primavera">
        <h1 class="fw-bold">Inspirados en los sabores tradicionales</h1>
        <p class="fs-4">Nuestro restaurante ofrece una interpretacion fresca y creativa y original de la comida china.</p>
    </x-img-section>

    <x-img-section img="{{ asset('assets/img/wantan_frito.webp') }}" imgalt="Rollitos de primavera" class="flex-row-reverse">
        <h1 class="fw-bold">Un buen destino para cualquier ocasion</h1>
        <p class="fs-4">La experiencia de nuestro restaurante hace que puedas pasar momentos agradables en cualquier ocasion.</p>
    </x-img-section>

    <x-img-section img="{{ asset('assets/img/lichi.webp') }}" imgalt="Rollitos de primavera">
        <h1 class="fw-bold">Una variedad de platos, comida y bebidas</h1>
        <p class="fs-4">Nuestro menu de 20 platos, comida y bebidas nos permite tener una variadad de la comida china popular.</p>
    </x-img-section>

@endsection
