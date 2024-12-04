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
        @if (Session::get('success'))
            @php $message = Session::get('success') @endphp
            <x-callout type="success" class="mt-0">
                <x-slot name="title">Aviso</x-slot>
                {{ $message }}
            </x-callout>
        @endif

        <h1 class="text-center">Estos son los datos de tu reservación</h1>
        <form action="#" method="post">
            <div class="row row-cols-auto align-items-end">
                <div class="col mx-auto mt-2">
                    <label for="id" class="form-label">ID</label>
                    <input value="{{ $reservation->id }}" disabled readonly type="number" name="id" id="id"
                        class="form-control">
                </div>
                <div class="col mx-auto mt-2">
                    <label for="name" class="form-label">Nombre</label>
                    <input value="{{ $reservation->name }}" disabled readonly type="text" name="name" id="name"
                        class="form-control section-input">
                </div>
                <div class="col mx-auto mt-2">
                    <label for="phone" class="form-label">Número de teléfono</label>
                    <input value="{{ $reservation->phone }}" disabled readonly type="number" name="phone" id="phone"
                        class="form-control section-input">
                </div>
                <div class="col mx-auto mt-2">
                    <label for="reservation_date" class="form-label">Fecha</label>
                    <input value="{{ $reservation->reservation_date }}" disabled readonly type="datetime-local"
                        name="reservation_date" id="reservation_date" class="form-control section-input">
                </div>
                <div class="col mx-auto mt-2">
                    <label for="number_of_people" class="form-label">Número de personas</label>
                    <input value={{ $reservation->number_of_people }} disabled readonly type="number"
                        name="number_of_people" id="number_of_people" class="form-control section-input">
                </div>
            </div>
        </form>

        <div class="mt-3">
            <a class="btn btn-light mt-2" href="{{ route('reservations.edit', $reservation->id) }}" role="button">
                <span class="fa-solid fa-pen-to-square"></span>
                Editar reservación
            </a>

            <form action="{{ route('reservations.destroy', $reservation->id) }}" method="post" class="d-inline">
                @csrf
                @method('DELETE')

                <button type="submit" class="btn btn-danger mt-2">
                    <span class="fa-solid fa-trash"></span>
                    Eliminar reservación
                </button>
            </form>
        </div>
    </section>


@endsection
