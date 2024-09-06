<?php

namespace App\Http\Controllers;

use App\Models\Commande;
use App\Models\Expedition;
use Illuminate\Http\Request;
use Symfony\Component\Console\Input\Input;

class AccueilFrontController extends Controller
{
    public function index(){
        return view('frontend.accueil');
    }


     public function suivreColis(Request $request)
     {
        // Validation du formulaire
        try {
            $request->validate([
                'numeroColis' => 'required|string|max:255',
            ]);

            // Récupérer le numéro de colis depuis la requête
            $numeroColis = $request->input('numeroColis');

            // Recherche du colis dans la base de données
            $colis = Commande::where('numeroColis', $numeroColis)->first();
            $statut = $colis->statut;
            // dd($statut);
            if (!$colis) {
                // Colis non trouvé, gérer l'erreur ou retourner à la vue avec un message d'erreur
                return back()->with('error', 'Le numéro de colis spécifié est introuvable.');
            }
            return response()->json([
                'success' => true,
                'colis' => $colis,
                'numeroColis' => $numeroColis,
                'statut' => $statut
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'colis' => $th->getMessage(),
            ]);
        }
     }

     public function suivreColisExp(Request $request)
     {
        // Validation du formulaire
        try {
            $request->validate([
                'numeroColis' => 'required|string|max:255',
            ]);

            // Récupérer le numéro de colis depuis la requête
            $numeroColis = $request->input('numeroColis');

            // Recherche du colis dans la base de données
            $colis = Expedition::where('numeroColis', $numeroColis)->first();
            $statut = $colis->statut;
            // dd($statut);
            if (!$colis) {
                // Colis non trouvé, gérer l'erreur ou retourner à la vue avec un message d'erreur
                return back()->with('error', 'Le numéro de colis spécifié est introuvable.');
            }
            return response()->json([
                'success' => true,
                'colis' => $colis,
                'numeroColis' => $numeroColis,
                'statut' => $statut
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'colis' => $th->getMessage(),
            ]);
        }
     }
}
