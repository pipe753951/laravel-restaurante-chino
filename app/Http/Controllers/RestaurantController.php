<?php

namespace App\Http\Controllers;

use App\Models\Food;
use Illuminate\Http\Request;

class RestaurantController extends Controller
{
    public function index(){
        $starters = Food::where('food_type', "Entrada")->get();

        return view('index', compact('starters'));
    }

    public function menu(){
        $starters = Food::where('food_type', "Entrada")->get();
        $main_dishes = Food::where('food_type', "Plato principal")->get();
        $accompaniments = Food::where('food_type', "Acompañamiento")->get();
        $desserts = Food::where('food_type', "Postre")->get();
        $drinks = Food::where('food_type', "Bebida")->get();

        return view('menu', compact('starters', 'main_dishes', 'accompaniments', 'desserts', 'drinks'));
    }

    public function aboutUs(){
        return view('about-us');
    }
}
