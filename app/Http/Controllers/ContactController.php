<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\ContactFormMail;

class ContactController extends Controller
{
    public function index(){
        return view ('frontend.contact');
    }

    public function submitContactForm(Request $request)
    {
        $validatedData = $request->validate([
            'nom' => 'required|string|max:255',
            'email' => 'required|email',
            'sujet' => 'required|string|max:255',
            'message' => 'required|string',
        ]);
        Mail::to('contact@dedravoexpress.com')->send(new ContactFormMail($validatedData));
        return redirect()->route('contact')->with('success', 'Votre message a bien été envoyé!');
    }
}
