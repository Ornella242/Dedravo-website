<?php

namespace App\Http\Controllers;

use App\Models\Taux;
use Illuminate\Http\Request;

class TauxController extends Controller
{
    public function index()
    {
         /** @var \App\Models\User $user */
         $user = auth()->user();
         // Vérification des permissions de l'utilisateur
        if ($user->hasPermission('lecture_des_taux')) {
            // Validation des données de la requête
            $tarifs = Taux::all();
            // dd($tarifs);
            return view('dashboard.taux', compact('tarifs'));
        }else{
            return redirect()->route('accueilMembre')->with('error', 'Vous n\'avez pas la permission de voir la liste des taux.');

        }

    }

    public function enregistrer(Request $request)
    {
        // Validation des données pour l'enregistrement
        //  dd($request);

         /** @var \App\Models\User $user */
         $user = auth()->user();
         // Vérification des permissions de l'utilisateur
        if ($user->hasPermission('ajout_des_taux')) {
            // Validation des données de la requête
            if($request->nom == "Commandes"){

                $request->validate([
                    'nom' => 'required|string|max:255',
                    'montant' => 'required|numeric',
                    'signecommande' => 'required|in:<,<=,>,>=,/kg',
                    'montantTaux' => 'required|numeric',
                    'taux' => 'required|in:%,€',
                ]);

                // Récupération des données du formulaire
                $nom = $request->input('nom');
                $montant = $request->input('montant');
                $signe = $request->input('signecommande');
                $montantTaux = $request->input('montantTaux');
                $taux = $request->input('taux');

                // Enregistrement dans la base de données (création)
                Taux::create([
                    'nom' => $nom,
                    'montant' => $montant,
                    'signe' => $signe,
                    'montantTaux' => $montantTaux,
                    'taux' => $taux,
                ]);

                // Redirection après traitement
                return redirect()->route('dashboard.taux')->with('success', 'Taux ajouté avec succès');
            }else{
                $request->validate([
                    'nom' => 'required|string|max:255',
                    'montant' => 'required|numeric',
                    'signelivraison' => 'required|in:<,<=,>,>=,/kg',

                ]);

                // Récupération des données du formulaire
                $nom = $request->input('nom');
                $montant = $request->input('montant');
                $signe = $request->input('signelivraison');


                // Enregistrement dans la base de données (création)
                Taux::create([
                    'nom' => $nom,
                    'montant' => $montant,
                    'signe' => $signe,

                ]);

                // Redirection après traitement
                return redirect()->route('dashboard.taux')->with('success', 'Taux ajouté avec succès');
            }
        }else{
            return redirect()->route('dashboard.taux')->with('error', 'Vous n\'avez pas la permission d\'ajouter un taux.');

        }
    }

    public function modifier(Request $request, $id)
    {
         /** @var \App\Models\User $user */
         $user = auth()->user();
         // Vérification des permissions de l'utilisateur
        if ($user->hasPermission('modification_des_taux')) {
            if($request->nom =="Commandes"){
                $request->validate([

                    'montantTaux' =>'required|numeric',
                    'taux' => 'required|in:%,€',
                ]);
                // Récupération des données du formulaire
                $montantTaux = $request->input('montantTaux');
                $taux = $request->input('taux');

                // Recherche de l'entrée à modifier
                $modele = Taux::findOrFail($id);

                // Mise à jour des données dans la base de données
                $modele->update([
                    'montantTaux' => $montantTaux,
                    'taux' => $taux,
                ]);

                // Redirection après traitement
                return redirect()->route('dashboard.taux')->with('success', 'Taux modifié avec succès');
            }else{
                $request->validate([
                    'montant' =>'required|numeric',
                ]);

                // Récupération des données du formulaire
                $montant = $request->input('montant');

                // Recherche de l'entrée à modifier
                $modele = Taux::findOrFail($id);

                // Mise à jour des données dans la base de données
                $modele->update([
                    'montant' => $montant,
                ]);

                // Redirection après traitement
                return redirect()->route('dashboard.taux')->with('success', 'Taux modifié avec succès');
            }
        }else{
            return redirect()->route('dashboard.taux')->with('error', 'Vous n\'avez pas la permission de modifier un taux.');
        }
    }
}
