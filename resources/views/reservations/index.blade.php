@php
    $webpageroute = 'reservations';
@endphp

@extends('layouts.webpage')

@section('title', 'Restaurante Chino - Consultar reservaciones')

@section('main')
    <section class="main-section">
        <div class="main-section-content">
            <h1 class="main-header">¡Hola!</h1>
            <p class="main-parragraph">Aqui puedes consultar las reservaciones que creaste.</p>
            <p class="main-parragraph">Además, aqui puedes editarlas y eliminarlas.</p>
        </div>
    </section>

    <div class="container-xxl">
        <x-callout>
            <x-slot name="title">Nota</x-slot>
            Si deseas reservar, ve a la <a href="{{ route('index') }}" class="text-white">pagina de inicio</a>.
        </x-callout>
    </div>

    <section class="reservation-section">
        <h1 class="text-center">Introduce un ID para buscar</h1>
        <form action="{{ route('reservations.find') }}" method="post">
            @csrf

            <div class="row row-cols-auto align-items-end">
                <div class="col mx-auto mt-3">
                    <label for="id" class="form-label">ID</label>
                    <input type="number" name="id" id="id" class="form-control">

                    @error('id')
                        <div class="fw-bold mb-0">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col mx-auto mt-3">
                    <button type="submit" class="btn btn-light">Consultar</button>
                </div>
            </div>
        </form>
    </section>
@endsection
