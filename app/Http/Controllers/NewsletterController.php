<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreNewsletterEmailRequest;
use App\Models\NewsletterEmail;
use Illuminate\Http\Request;

class NewsletterController extends Controller
{
    public function store(StoreNewsletterEmailRequest $request){
        NewsletterEmail::create($request->all());

        return redirect()->route('index')->with('newsletter-success', '¡Tu correo fue guardado de forma exitosa!');
    }
}
