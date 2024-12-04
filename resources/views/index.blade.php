@php
    $webpageroute = 'index';
@endphp

@extends('layouts.webpage')

@section('title', 'Restaurante Chino - Inicio')

@section('main')
    <section class="main-section">
        <div class="main-section-content">
            <h1 class="main-header">¡Bienvenido!</h1>
            <p class="main-parragraph">Estos son nuestros platos.</p>
        </div>
    </section>

    <section class="reservation-section">
        @if (Session::get('reservation-success'))
            @php $message = Session::get('reservation-success') @endphp
            <x-callout type="success" class="mt-0">
                <x-slot name="title">Aviso</x-slot>
                {{ $message }}
            </x-callout>
        @endif

        <h1 class="text-center">Reserva una mesa</h1>
        <form action="{{ route('reservations.store') }}" method="post">
            @csrf

            <div class="row row-cols-auto align-items-end">
                <div class="col mx-auto mt-2">
                    <label for="name" class="form-label">Nombre</label>
                    <input type="text" name="name" id="name" class="form-control section-input">
                    
                    @error('name')
                        <div class="fw-bold mb-0">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col mx-auto mt-2">
                    <label for="phone" class="form-label">Número de teléfono</label>
                    <input type="tel" name="phone" id="phone" maxlength="15" class="form-control section-input">

                    @error('phone')
                        <div class="fw-bold mb-0">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col mx-auto mt-2">
                    <label for="reservation_date" class="form-label">Fecha</label>
                    <input type="datetime-local" name="reservation_date" id="reservation_date"
                        class="form-control section-input">

                    @error('reservation_date')
                        <div class="fw-bold mb-0">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col mx-auto mt-2">
                    <label for="number_of_people" class="form-label">Número de personas</label>
                    <input type="number" name="number_of_people" id="number_of_people" class="form-control section-input">

                    @error('number_of_people')
                        <div class="fw-bold mb-0">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col mx-auto mt-3">
                    <button type="submit" class="btn btn-light">Reservar</button>
                </div>
            </div>
        </form>
    </section>

    <section>
        <h1 class="text-center mb-3" id="platos-populares">Estos son nuestros platos más populares</h1>
        <div class="row">
            @foreach ($starters as $starter)
                <div class="col">
                    <x-product-card class="mx-auto"
                        image="{{ asset('assets/img/' . ($starter->slot ?? 'default') . '.webp') }}">
                        {{ $starter->name }}

                        @if ($starter->chinese_name)
                            <x-slot name="chinese_name">{{ $starter->chinese_name }}</x-slot>
                        @endif
                        <x-slot name="price">{{ $starter->price }}</x-slot>
                    </x-product-card>
                </div>
            @endforeach
        </div>
    </section>

    <x-img-section img="{{ asset('assets/img/pastelitos_luna.webp') }}" imgalt="Arroz frito">
        <h1>Un buen destino para cualquier ocasion</h1>
        <p class="fs-4">La experiencia de nuestro restaurante hace que puedas pasar momentos agradables en cualquier ocasion.</p>
    </x-img-section>
@endsection
