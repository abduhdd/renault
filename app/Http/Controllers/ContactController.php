<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;



class ContactController extends Controller
{
    public function index()
    {
        return view('contact');
    }

    public function store(Request $request)
    {
        // Validation des données du formulaire
        $validated = $request->validate([
            'name' => 'required|max:255',
            'email' => 'required|email',
            'message' => 'required',
        ]);

       $webhookUrl = env('MAKE_WEBHOOK_URL');
          Http::post($webhookUrl, $validated);
       

        // Créer un nouveau contact dans la base de données
        Contact::create($validated);

        return redirect()->route('contact')->with('success', 'Votre message a été envoyé avec succès!');
    }
}