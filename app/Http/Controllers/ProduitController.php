<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produit;

class ProduitController extends Controller
{
    public function produits() {
        /** @var \App\Models\User $user */
        $user = auth()->user();
           // Vérification des permissions de l'utilisateur
        if ($user->hasPermission('lecture_des_produits')) {
            $produits = Produit::all();
            return view('dashboard.produits')->with("produits", $produits);
        }else{
            return redirect()->route('accueilMembre')->with('error', 'Vous n\'avez pas la permission de voir la liste des produits.');
        }

    }
}
