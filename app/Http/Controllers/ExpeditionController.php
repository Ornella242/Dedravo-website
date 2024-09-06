<?php

namespace App\Http\Controllers;

use App\Models\Expedition;
use App\Models\User;
use App\Models\Facture;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

# 1. La facade QrCode
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Http\Request;

class ExpeditionController extends Controller
{
    public function expeditions() {
        $expeditions = Expedition::join('users', 'expeditions.user_id', '=', 'users.id')
            ->select('expeditions.*', 'users.nom as nom_client', 'users.prenom as prenom_client')
            ->orderBy('expeditions.id', 'desc')
            ->take(50)
            ->get();
        return view('dashboard.expeditions')->with("expeditions", $expeditions);
    }


    public function expeditionsEnAttentes() {
        $expeditions = Expedition::join('users', 'expeditions.user_id', '=', 'users.id')
            ->select('expeditions.*', 'users.nom as nom_client', 'users.prenom as prenom_client')
            ->whereNull('expeditions.dateEnvoi')
            ->whereNull('expeditions.dateArriver')
            ->whereNull('expeditions.dateReception')
            ->orderBy('expeditions.id', 'desc')
            ->take(50)
            ->get();

        return view('dashboard.expeditions')->with("expeditions", $expeditions);
    }

    public function expeditionsEnCours() {
        $expeditions = Expedition::join('users', 'expeditions.user_id', '=', 'users.id')
            ->select('expeditions.*', 'users.nom as nom_client', 'users.prenom as prenom_client')
            ->whereNotNull('expeditions.dateEnvoi')
            ->whereNull('expeditions.dateArriver')
            ->whereNull('expeditions.dateReception')
            ->orderBy('expeditions.id', 'desc')
            ->take(50)
            ->get();

        return view('dashboard.expeditions')->with("expeditions", $expeditions);
    }

    public function expeditionsArrivees() {
        $expeditions = Expedition::join('users', 'expeditions.user_id', '=', 'users.id')
            ->select('expeditions.*', 'users.nom as nom_client', 'users.prenom as prenom_client')
            ->whereNotNull('expeditions.dateEnvoi')
            ->whereNotNull('expeditions.dateArriver')
            ->whereNull('expeditions.dateReception')
            ->orderBy('expeditions.id', 'desc')
            ->take(50)
            ->get();

        return view('dashboard.expeditions')->with("expeditions", $expeditions);
    }

    public function expeditionsLivrees() {
        $expeditions = Expedition::join('users', 'expeditions.user_id', '=', 'users.id')
            ->select('expeditions.*', 'users.nom as nom_client', 'users.prenom as prenom_client')
            ->whereNotNull('expeditions.dateEnvoi')
            ->whereNotNull('expeditions.dateArriver')
            ->whereNotNull('expeditions.dateReception')
            ->orderBy('expeditions.id', 'desc')
            ->take(50)
            ->get();

        return view('dashboard.expeditions')->with("expeditions", $expeditions);
    }

    public function detailsExpedition($id) {
         /** @var \App\Models\User $user */
         $user = auth()->user();
         // Vérification des permissions de l'utilisateur
         if ($user->hasPermission('lecture_détails_expeditions')) {
            $expedition = Expedition::findOrFail($id);
            $client = User::where('id', $expedition->user_id)->first();
            return view('dashboard.details-expedition', [
                'expedition' => $expedition,
                'client' => $client,
            ]);
         } else {
            if(Auth::user()->role->name == 'Client') {
                return redirect()->route('expeditionsClient')->with('error', 'Vous n\'avez pas la permission de voir les détails d\'une expédition');
            }else {
                return redirect()->route('expeditions')->with('error', 'Vous n\'avez pas la permission de voir les détails d\'une expédition');
            }
         }
    }


    public function ajouterExpedition(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = auth()->user();
        
        // Vérification des permissions de l'utilisateur
        if ($user->hasPermission('ajout_des_expeditions')) {
            $request->validate([
                'typeChoisi' => 'required|in:particulier,entreprise,existant',
            ]);
    
            // Créer ou sélectionner l'utilisateur
            if ((int) $request->input('client') == 0) {
                if ($request->input('typeChoisi') == "particulier") {
                    $existingUser = User::where('email', $request->input('emailParticulier'))->first();
                    if ($existingUser) {
                        return redirect()->route('commandes')->with('error', 'Un utilisateur avec cet email existe déjà dans la base de données. Veuillez ajouter la commande dans la partie client existant');
                    }
    
                    $request->validate([
                        'nomParticulier' => 'required|string|max:255',
                        'prenomParticulier' => 'required|string|max:255',
                        'emailParticulier' => 'required|email|max:255|unique:users,email',
                        'telephoneParticulier' => 'required|string|max:15',
                        'adresseParticulier' => 'required|string|max:255',
                    ]);
    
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
    
                } elseif ($request->input('typeChoisi') == "entreprise") {
                    $existingUserEmail = User::where('email', $request->input('emailEntreprise'))->first();
                    $existingIFU = User::where('ifu', $request->input('ifuEntreprise'))->first();
                    if ($existingUserEmail) {
                        return redirect()->route('commandes')->with('error', 'Un utilisateur avec cet email existe déjà dans la base de données. Veuillez ajouter la commande dans la partie client existant');
                    } elseif ($existingIFU) {
                        return redirect()->route('commandes')->with('error', 'Un utilisateur avec cet IFU existe déjà dans la base de données. Veuillez ajouter la commande dans la partie client existant');
                    }
    
                    $request->validate([
                        'nomEntreprise' => 'required|string|max:255',
                        'ifuEntreprise' => 'required|string|max:13',
                        'emailEntreprise' => 'required|email|max:255|unique:users,email',
                        'telephoneEntreprise' => 'required|string|max:15',
                        'adresseEntreprise' => 'required|string|max:255',
                    ]);
    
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
    
            // Créer l'expédition
            $expedition = new Expedition();
            $expedition->numero_expedition = getLastNumeroExpedition();
            $expedition->numeroColis = "EXP".generateNumeroColis();
            $expedition->user_id = $user_id;
            $expedition->created_by = Auth::user()->id;
            $expedition->depart = $request->input('depart');
            $expedition->destination = $request->input('destination');
            $expedition->descriptionProduit = $request->input('description_produit');
            $expedition->montantExpedition = $request->input('montant_expedition');
            $expedition->dateDepot = now();
            $expedition->poids = $request->input('poids');
            $expedition->statut = "En attente";
            $expedition->save();
    
            // Créer la facture associée à l'expédition
            $facture = new Facture();
            $next_numero = Facture::max('numero') + 1;
            $facture->numero = str_pad($next_numero, 5, '0', STR_PAD_LEFT);
            $facture->type_reglement = $request->input('type_reglement', 'Non défini');
            $facture->user_id = $user_id;
            $facture->expedition_id = $expedition->id; // Associer la facture à l'expédition
            $facture->save();
    
            // Générer et sauvegarder le QR Code pour l'expédition
            $qrContent = $expedition->numeroColis;
            $logoPath = public_path('img/images/logo.png');
            $qrcode = QrCode::encoding("UTF-8")
                        ->color(0, 0, 0)
                        ->backgroundColor(255, 255, 255)
                        ->size(500)
                        ->merge($logoPath, 0.3, true)
                        ->generate($qrContent);
    
            $fileName = $expedition->id . '_' . time() . '.svg';
            $filePath = 'public/qrcode/' . $fileName;
    
            Storage::put($filePath, $qrcode);
            $qrCodeUrl = Storage::url($filePath);
    
            // Mettre à jour le QR Code de l'expédition
            $expedition->qrCode = $fileName;
            $expedition->save();
    
            return redirect()->back()->with('success', 'Expédition ajoutée avec succès.');
        } else {
            return redirect()->route('expeditions')->with('error', 'Vous n\'avez pas la permission d\'ajouter une expédition');
        }
    }    



    public function supprimerExpedition(Request $request, $id)
    {
        /** @var \App\Models\User $user */
        $user = auth()->user();
        
        // Vérification des permissions de l'utilisateur
        if ($user->hasPermission('suppression_des_expeditions')) {
            $expedition = Expedition::findOrFail($id);
            
            // Supprimer le client associé si spécifié
            if ($request->has('delete_client') && $request->input('delete_client') == 1) {
                $client = $expedition->client;
                if ($client) {
                    $client->delete();
                }
            }
            
            // Supprimer l'expédition
            $expedition->delete();

            return redirect()->back()->with('success', 'Expédition supprimée avec succès.');
        } else {
            return redirect()->route('expeditions')->with('error', 'Vous n\'avez pas la permission de supprimer une expédition.');
        }
    }


    public function preview($id)
    {
        $expedition = Expedition::find($id);
        $client = User::where('id', $expedition->user_id)->first();
        return view('dashboard.commande_preview', compact('expedition', 'client'));
    }


    public function ajouterNote(Request $request) {

        $request->validate([
            'expedition_id' => 'required|integer',
            'note' => 'required|string',
        ]);

        $expedition = Expedition::findOrFail($request->input("expedition_id"));

        if($expedition) {
            $expedition->notes = $request->input("note");
            $expedition->save();

            return redirect()->back()->with('success', 'Note ajoutée avec succès');
        } else {
            return redirect()->route('expeditions')->with('error', "Expédition introuvable");
        }
    }
}
