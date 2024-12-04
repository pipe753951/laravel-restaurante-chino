@php
    $webpageroute = 'menu';
@endphp

@extends('layouts.webpage')

@section('title', 'Restaurante Chino - Inicio')

@section('main')
    <section class="main-section">
        <div class="main-section-content">
            <h1 class="main-header">El menú de comida china</h1>
            <p class="main-parragraph">Descubre la comida china que hay en nuestro restaurante.</p>
        </div>
    </section>

    <section>
        <h1 class="text-center my-3" id="entradas">Estas son nuestras entradas</h1>
        <div class="line"></div>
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

    <section>
        <h1 class="text-center my-3" id="platosprincipales">Estos son nuestros platos principales</h1>
        <div class="line"></div>
        <div class="row">
            @foreach ($main_dishes as $main_dish)
                <div class="col">
                    <x-product-card class="mx-auto"
                        image="{{ asset('assets/img/' . ($main_dish->slot ?? 'default') . '.webp') }}">
                        {{ $main_dish->name }}

                        @if ($main_dish->chinese_name)
                            <x-slot name="chinese_name">{{ $main_dish->chinese_name }}</x-slot>
                        @endif


                        <x-slot name="price">{{ $main_dish->price }}</x-slot>
                    </x-product-card>
                </div>
            @endforeach
        </div>
    </section>

    <section>
        <h1 class="text-center my-3" id="acompanamientos">Estos son nuestros acompañamientos</h1>
        <div class="line"></div>
        <div class="row">
            @foreach ($accompaniments as $accompaniment)
                <div class="col">
                    <x-product-card class="mx-auto"
                        image="{{ asset('assets/img/' . ($accompaniment->slot ?? 'default') . '.webp') }}">
                        {{ $accompaniment->name }}

                        <x-slot name="price">{{ $accompaniment->price }}</x-slot>
                    </x-product-card>
                </div>
            @endforeach
        </div>
    </section>

    <section>
        <h1 class="text-center my-3" id="acompanamientos">Estos son nuestros postres</h1>
        <div class="line"></div>
        <div class="row">
            @foreach ($desserts as $dessert)
                <div class="col">
                    <x-product-card class="mx-auto"
                        image="{{ asset('assets/img/' . ($dessert->slot ?? 'default') . '.webp') }}">
                        {{ $dessert->name }}

                        @if ($dessert->chinese_name)
                            <x-slot name="chinese_name">{{ $dessert->chinese_name }}</x-slot>
                        @endif

                        <x-slot name="price">{{ $dessert->price }}</x-slot>
                    </x-product-card>
                </div>
            @endforeach
        </div>
    </section>


    <section>
        <h1 class="text-center my-3" id="bebidas">Estas son nuestras bebidas</h1>
        <div class="line"></div>
        <div class="row">
            @foreach ($drinks as $drink)
                <div class="col">
                    <x-product-card class="mx-auto"
                        image="{{ asset('assets/img/' . ($drink->slot ?? 'default') . '.webp') }}">
                        {{ $drink->name }}

                        <x-slot name="price">{{ $drink->price }}</x-slot>
                    </x-product-card>
                </div>
            @endforeach
        </div>
    </section>

@endsection
