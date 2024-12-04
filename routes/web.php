<?php

use App\Http\Controllers\NewsletterController;
use App\Http\Controllers\RestaurantController;
use App\Http\Controllers\ReservationController;
use Illuminate\Support\Facades\Route;

Route::get('/', [RestaurantController::class, 'index'])->name('index');
Route::get('/menu', [RestaurantController::class, 'menu'])->name('menu');
Route::get('/about_us', [RestaurantController::class, 'aboutUs'])->name('about_us');

Route::get('/reservaciones/consultar', [ReservationController::class, 'search'])->name('reservations.search');
Route::post('/reservaciones/consultar', [ReservationController::class, 'find'])->name('reservations.find');

Route::resource('reservaciones', ReservationController::class)
    ->except('create')
    ->names('reservations')
    ->parameters(['reservaciones' => 'reservation']);

Route::post('newsletter/', [NewsletterController::class, 'store'])->name('newsletter.store');
