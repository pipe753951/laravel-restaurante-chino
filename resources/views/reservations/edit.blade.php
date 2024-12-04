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

    <section class="reservation-section">
        <h1 class="text-center">Edita tu reservación</h1>
        <form action="{{ route('reservations.update', $reservation->id) }}" method="post">
            @csrf
            @method('PUT')

            <div class="row row-cols-auto align-items-end">
                <div class="col mx-auto mt-2">
                    <label for="name" class="form-label">Nombre</label>
                    <input value="{{ $reservation->name }}" type="text" name="name" id="name"
                        class="form-control section-input">

                    @error('name')
                        <div class="fw-bold mb-0">{{ $message }}</div>
                    @enderror

                </div>
                <div class="col mx-auto mt-2">
                    <label for="phone" class="form-label">Número de teléfono</label>
                    <input value="{{ $reservation->phone }}" type="number" name="phone" id="phone"
                        class="form-control section-input">

                    @error('phone')
                        <div class="fw-bold mb-0">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col mx-auto mt-2">
                    <label for="reservation_date" class="form-label">Fecha</label>
                    <input value="{{ $reservation->reservation_date }}" type="datetime-local" name="reservation_date"
                        id="reservation_date" class="form-control section-input">

                    @error('reservation_date')
                        <div class="fw-bold mb-0">{{ $message }}</div>
                    @enderror

                </div>
                <div class="col mx-auto mt-2">
                    <label for="number_of_people" class="form-label">Número de personas</label>
                    <input value="{{ $reservation->number_of_people }}" type="number" name="number_of_people"
                        id="number_of_people" class="form-control section-input">

                    @error('number_of_people')
                        <div class="fw-bold mb-0">{{ $message }}</div>
                    @enderror

                </div>
                <div class="col mx-auto mt-2">
                    <button type="submit" class="btn btn-success">
                        <span class="fa-solid fa-pen-to-square"></span>
                        Editar
                    </button>
                </div>
            </div>
        </form>
    </section>
@endsection
