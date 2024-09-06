<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Commande;
use App\Models\Produit;
use App\Models\User;
use App\Models\Facture;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

# 1. La facade QrCode
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class CommandeController extends Controller
{
    public function commandes() {
        $commandes = Commande::join('users', 'commandes.user_id', '=', 'users.id')
            ->select('commandes.*', 'users.nom as nom_client', 'users.prenom as prenom_client')
            ->orderBy('commandes.id', 'desc')
            ->take(50)
            ->get();
        return view('dashboard.commandes')->with("commandes", $commandes);
    }

    public function commandesEnAttentes() {
        $commandes = Commande::join('users', 'commandes.user_id', '=', 'users.id')
            ->select('commandes.*', 'users.nom as nom_client', 'users.prenom as prenom_client')
            ->whereNotNull('commandes.dateCommande')
            ->whereNull('commandes.dateEnvoi')
            ->whereNull('commandes.dateArriver')
            ->whereNull('commandes.dateReception')
            ->orderBy('commandes.id', 'desc')
            ->take(50)
            ->get();

        return view('dashboard.commandes')->with("commandes", $commandes);
    }

    public function commandesEnExpeditions() {
        $commandes = Commande::join('users', 'commandes.user_id', '=', 'users.id')
            ->select('commandes.*', 'users.nom as nom_client', 'users.prenom as prenom_client')
            ->whereNotNull('commandes.dateCommande')
            ->whereNotNull('commandes.dateEnvoi')
            ->whereNull('commandes.dateArriver')
            ->whereNull('commandes.dateReception')
            ->orderBy('commandes.id', 'desc')
            ->take(50)
            ->get();

        return view('dashboard.commandes')->with("commandes", $commandes);
    }

    public function commandesReceptionnees() {
        $commandes = Commande::join('users', 'commandes.user_id', '=', 'users.id')
            ->select('commandes.*', 'users.nom as nom_client', 'users.prenom as prenom_client')
            ->whereNotNull('commandes.dateCommande')
            ->whereNotNull('commandes.dateEnvoi')
            ->whereNotNull('commandes.dateArriver')
            ->whereNull('commandes.dateReception')
            ->orderBy('commandes.id', 'desc')
            ->take(50)
            ->get();

        return view('dashboard.commandes')->with("commandes", $commandes);
    }


    public function commandesLivrees() {
        $commandes = Commande::join('users', 'commandes.user_id', '=', 'users.id')
            ->select('commandes.*', 'users.nom as nom_client', 'users.prenom as prenom_client')
            ->whereNotNull('commandes.dateCommande')
            ->whereNotNull('commandes.dateEnvoi')
            ->whereNotNull('commandes.dateArriver')
            ->whereNotNull('commandes.dateReception')
            ->orderBy('commandes.id', 'desc')
            ->take(50)
            ->get();

        return view('dashboard.commandes')->with("commandes", $commandes);
    }


    public function detailsCommande($id) {
        /** @var \App\Models\User $user */
        $user = auth()->user();
        // Vérification des permissions de l'utilisateur
        if ($user->hasPermission('lecture_détails_commandes')) {
            $commande = Commande::findOrFail($id);
            $client = User::where('id', $commande->user_id)->first();
            $produits = Produit::where('commande_id', $id)->get();
            return view('dashboard.details-commande', [
                'commande' => $commande,
                'client' => $client,
                'produits' => $produits,
            ]);
        }else{
            if(Auth::user()->role->name == 'Client') {
                return redirect()->route('commandesClient')->with('error', 'Vous n\'avez pas la permission de voir les détails d\'une commande');
            } else {
                return redirect()->route('commandes')->with('error', 'Vous n\'avez pas la permission de voir les détails d\'une commande');
            }

        }

    }


    public function ajouterCommande(Request $request)
    {
         /** @var \App\Models\User $user */
         $user = auth()->user();
         // Vérification des permissions de l'utilisateur
        if ($user->hasPermission('ajout_des_commandes')) {

            $request->validate([
                'typeChoisi' => 'required|in:particulier,entreprise,existant',
                'nombreProduit' => 'required|integer|min:1',
            ]);
        //   dd($request->typeChoisi);
            // Créer ou sélectionner l'utilisateur
            if ((int) $request->input('client') == 0) {

                if ($request->input('typeChoisi') == "particulier") {
                    $existingUser = User::where('email', $request->input('emailParticulier'))->first();
                    if ($existingUser) {
                        return redirect()->route('commandes')->with('error', 'Un utilisateur avec cet email existe déjà dans la base de données.Veuillez ajouter la commande dans la partie client existant');
                    }
                    $request->validate([
                        'nomParticulier' => 'required|string|max:255',
                        'prenomParticulier' => 'required|string|max:255',
                        'emailParticulier' => 'required|email|max:255|unique:users,email',
                        'telephoneParticulier' => 'required|string|max:15',
                        'adresseParticulier' => 'required|string|max:255',
                    ]);
                    // dd($request);

                    $user = new User();
                    $user->nom = $request->input('nomParticulier');
                    $user->prenom = $request->input('prenomParticulier');
                    $user->email = $request->input('emailParticulier');
                    $user->typeUser = "particulier";
                    $user->role_id = 2;
                    $user->numero = $request->input('telephoneParticulier');
                    $user->adresse = $request->input('adresseParticulier');
                    $user->password = bcrypt('Client2024');
                    $user->save();

                    $user_id = $user->id;

                } elseif($request->input('typeChoisi') == "entreprise") {
                    $existingUserEmail = User::where('email', $request->input('emailEntreprise'))->first();
                    $existingIFU = User::where('ifu', $request->input('ifuEntreprise'))->first();
                    if ($existingUserEmail) {
                        return redirect()->route('commandes')->with('error', 'Un utilisateur avec cet email existe déjà dans la base de données.Veuillez ajouter la commande dans la partie client existant');
                    }elseif($existingIFU){
                        return redirect()->route('commandes')->with('error', 'Un utilisateur avec cet ifu existe déjà dans la base de données.Veuillez ajouter la commande dans la partie client existant');
                    }

                    $request->validate([
                        'nomEntreprise' => 'required|string|max:255',
                        'ifuEntreprise' => 'required|string|max:13',
                        'emailEntreprise' => 'required|email|max:255|unique:users,email',
                        'telephoneEntreprise' => 'required|string|max:15',
                        'adresseEntreprise' => 'required|string|max:255',
                    ]);
                    // dd($request);

                    $user = new User();
                    $user->nom = $request->input('nomEntreprise');
                    $user->ifu = $request->input('ifuEntreprise');
                    $user->email = $request->input('emailEntreprise');
                    $user->typeUser = "entreprise";
                    $user->role_id = 2;
                    $user->numero = $request->input('telephoneEntreprise');
                    $user->adresse = $request->input('adresseEntreprise');
                    $user->password = bcrypt('Client2024');
                    $user->save();
                    $user_id = $user->id;

                }

            } else {
                $request->validate([
                    'client' => 'required|exists:users,id',
                ]);
                $user_id = $request->input('client');
            }


            $commande = new Commande();
            $commande->numero_commande = getLastNumeroCommande();
            $commande->numeroColis = "CMD".generateNumeroColis();
            $commande->user_id = $user_id;
            $commande->created_by = Auth::user()->id;
            $commande->poids = $request->input('poids');
            $commande->montantCommande = 0;
            $commande->commission = 0;
            $commande->statut = "En attente";
            $commande->dateCommande = now();
            $commande->save();

            $nombreProduit = $request->input('nombreProduit');
            $totalMontant = 0;
            // dd($commande);

            // Créer les produits associés à la commande
            $produits = [];
            for ($i = 1; $i <= $nombreProduit; $i++) {
                $request->validate([
                    'nomProduit' . $i => 'required|string|max:255',
                    'quantite' . $i => 'required|integer|min:1',
                    'montant' . $i => 'required|numeric|min:0',
                    'lienProduit' . $i => 'required|url',
                ]);

                $produit = new Produit();
                $produit->nomProduit = $request->input('nomProduit' . $i);
                $produit->quantite = $request->input('quantite' . $i);
                $produit->montant = $request->input('montant' . $i);
                $produit->lienProduit = $request->input('lienProduit' . $i);
                $produit->commande_id = $commande->id; // Associer le produit à la commande
                $produits[] = $produit;
                $totalMontant += $produit->quantite * $produit->montant;
            }

            $commission = calculCommission($totalMontant, $request->input('poids'))['commission'];
            $commissionCommande = calculCommission($totalMontant, $request->input('poids'))['commissionCommande'];
            $commissionLivraison = calculCommission($totalMontant, $request->input('poids'))['commissionLivraison'];


            // Créer la facture associée à la commande
            $facture = new Facture();
            $next_numero = Facture::max('numero') + 1;
            $facture->numero = str_pad($next_numero, 5, '0', STR_PAD_LEFT);
            $facture->type_reglement = $request->input('type_reglement', 'Non défini');
            $facture->user_id = $user_id;
            $facture->commande_id = $commande->id; // Associer la facture à la commande
            $facture->save();

            // Associer la facture aux produits
            foreach ($produits as $produit) {
                $produit->facture_id = $facture->id;
                $produit->save();
            }

            // Générer et sauvegarder le QR Code pour la commande
            $qrContent = $commande->numeroColis;
            $logoPath = public_path('img/images/logo.png');
            $qrcode = QrCode::encoding("UTF-8")
                        ->color(0, 0, 0)
                        ->backgroundColor(255, 255, 255)
                        ->size(500)
                        ->merge($logoPath, 0.3, true)
                        ->generate($qrContent);

            $fileName = $commande->id . '_' . time() . '.svg';
            $filePath = 'public/qrcode/' . $fileName;

            Storage::put($filePath, $qrcode);
            $qrCodeUrl = Storage::url($filePath);

            // Mettre à jour le montant total de la commande et le QR Code
            $commande->montantCommande = $totalMontant;
            $commande->commission = $commission;
            $commande->commissionCommande = $commissionCommande;
            $commande->commissionLivraison = $commissionLivraison;
            $commande->qrCode = $fileName;
            $commande->save();

            return redirect()->back()->with('success', 'Commande ajoutée avec succès.');
        }else{
            return redirect()->route('commandes')->with('error', 'Vous n\'avez pas la permission d\'ajouter une commande');
        }

    }



    public function supprimerCommande(Request $request, $id)
    {
         /** @var \App\Models\User $user */
         $user = auth()->user();
         // Vérification des permissions de l'utilisateur
        if ($user->hasPermission('suppression_des_commandes')) {
                $commande = Commande::findOrFail($id);
                if ($request->has('delete_client') && $request->input('delete_client') == 1) {
                    $client = $commande->client;
                    if ($client) {
                        $client->delete();
                    }
                }

                $commande->delete();

                return redirect()->back()->with('success', 'Commande supprimée avec succès.');
        }else{
            return redirect()->route('commandes')->with('error', 'Vous n\'avez pas la permission de supprimer une commande.');

        }

    }

    public function preview($id)
    {
        $commande = Commande::find($id);
        $client = User::where('id', $commande->user_id)->first();
        // $client = $commande->client;
        //   dd($commande);
        return view('dashboard.commande_preview', compact('commande', 'client'));
    }

    public function calculCommission(Request $request)
    {
        $poids = $request->input('poids');
        $totalMontant = $request->input('totalMontant');

        $resultat = calculCommission($totalMontant, $poids);

        return response()->json([
            'message' => $resultat['commission'],
            'commande_id' => $resultat['commande_id'],
            'livraison_id' => $resultat['livraison_id'],
            'commissionCommande' => $resultat['commissionCommande'],
            'commissionLivraison' => $resultat['commissionLivraison'],
        ]);
    }


    public function modifierMontantLivraison(Request $request) {

        $commande = Commande::findOrFail($request->input("commande_id"));

        if($commande) {
            $commission = calculCommission($commande->montantCommande, $request->input('poids'))['commission'];
            $commissionCommande = calculCommission($commande->montantCommande, $request->input('poids'))['commissionCommande'];
            $commissionLivraison = calculCommission($commande->montantCommande, $request->input('poids'))['commissionLivraison'];
    
            $commande->commission = $commission;
            $commande->commissionCommande = $commissionCommande;
            $commande->commissionLivraison = $commissionLivraison;
            $commande->poids = $request->input("poids");
            $commande->save();

            return redirect()->back()->with('success', 'Livraison ajouté avec succès');
        } else {
            return redirect()->route('commandes')->with('error', 'Commande introuvable');
        }
    }

    public function ajouterNote(Request $request) {

        $request->validate([
            'commande_id' => 'required|integer',
            'note' => 'required|string',
        ]);

        $commande = Commande::findOrFail($request->input("commande_id"));

        if($commande) {
            $commande->notes = $request->input("note");
            $commande->save();

            return redirect()->back()->with('success', 'Note ajoutée avec succès');
        } else {
            return redirect()->route('commandes')->with('error', "Commande introuvable");
        }
    }
}
