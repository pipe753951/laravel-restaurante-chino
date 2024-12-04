<?php

namespace App\Http\Controllers;

use App\Http\Requests\FindReservationRequest;
use App\Http\Requests\StoreReservationRequest;
use App\Models\Reservation;
use Illuminate\Http\Request;

class ReservationController extends Controller
{
    public function index(Request $reservation){
        return view('reservations.index');
    }

    public function find(FindReservationRequest $request){
        return redirect()->route('reservations.show', $request->id);
    }

    public function show(Reservation $reservation){
        return view('reservations.show', compact('reservation'));
    }

    public function store(StoreReservationRequest $request){
        $reservation = Reservation::create($request->all());

        $reservationid = $reservation->id;
        
        return redirect()->route('index')->with('reservation-success', '¡Tu reservacion fue hecha de forma exitosa!, el ID de tu reservación es: '. $reservationid);
    }

    public function edit(Reservation $reservation){
        return view('reservations.edit', compact('reservation'));
    }

    public function update(StoreReservationRequest $request, Reservation $reservation){
        $reservation->update($request->all());

        return redirect()->route('reservations.show', $reservation)->with('success', '¡Tu reservación fue editada de forma exitosa!');
    }
    
    public function destroy(Request $request, Reservation $reservation){
        $reservation->delete();

        return redirect()->route('index')->with('reservation-success', '¡Tu reservación fue eliminada de forma exitosa!');
    }
}
