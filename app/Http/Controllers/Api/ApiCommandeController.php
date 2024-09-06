<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Commande;
use App\Models\User;
use App\Models\Produit;

use Illuminate\Support\Facades\Storage;

class ApiCommandeController extends Controller
{
    public function commandes() {
        $commandes = Commande::join('users', 'commandes.user_id', '=', 'users.id')
            ->select('commandes.*', 'users.nom as nom_client', 'users.prenom as prenom_client')
            ->orderBy('commandes.id', 'desc')
            ->get();
        return response()->json(['commandes' => $commandes], 200);
    }


    public function commandesEnAttentes()
    {
        $commandes = Commande::join('users', 'commandes.user_id', '=', 'users.id')
            ->select('commandes.*', 'users.nom as nom_client', 'users.prenom as prenom_client')
            ->whereNotNull('commandes.dateCommande')
            ->whereNull('commandes.dateEnvoi')
            ->whereNull('commandes.dateArriver')
            ->whereNull('commandes.dateReception')
            ->orderBy('commandes.id', 'desc')
            ->take(50)
            ->get();

        return response()->json(['commandes' => $commandes], 200);
    }


    public function commandesEnExpeditions()
    {
        $commandes = Commande::join('users', 'commandes.user_id', '=', 'users.id')
            ->select('commandes.*', 'users.nom as nom_client', 'users.prenom as prenom_client')
            ->whereNotNull('commandes.dateCommande')
            ->whereNotNull('commandes.dateEnvoi')
            ->whereNull('commandes.dateArriver')
            ->whereNull('commandes.dateReception')
            ->orderBy('commandes.id', 'desc')
            ->take(50)
            ->get();

        return response()->json(['commandes' => $commandes], 200);
    }

    public function commandesReceptionnees()
    {
        $commandes = Commande::join('users', 'commandes.user_id', '=', 'users.id')
            ->select('commandes.*', 'users.nom as nom_client', 'users.prenom as prenom_client')
            ->whereNotNull('commandes.dateCommande')
            ->whereNotNull('commandes.dateEnvoi')
            ->whereNotNull('commandes.dateArriver')
            ->whereNull('commandes.dateReception')
            ->orderBy('commandes.id', 'desc')
            ->take(50)
            ->get();

        return response()->json(['commandes' => $commandes], 200);
    }

    public function commandesLivrees()
    {
        $commandes = Commande::join('users', 'commandes.user_id', '=', 'users.id')
            ->select('commandes.*', 'users.nom as nom_client', 'users.prenom as prenom_client')
            ->whereNotNull('commandes.dateCommande')
            ->whereNotNull('commandes.dateEnvoi')
            ->whereNotNull('commandes.dateArriver')
            ->whereNotNull('commandes.dateReception')
            ->orderBy('commandes.id', 'desc')
            ->take(50)
            ->get();

        return response()->json(['commandes' => $commandes], 200);
    }

    
    public function detailsCommande($numeroColis)
    {
        try {
            $commande = Commande::where('numeroColis', $numeroColis)->first();
            $client = User::where('id', $commande->user_id)->first();
            $produits = Produit::where('commande_id', $commande->id)->get();

            return response()->json([
                'success' => true,
                'commande' => $commande,
                'client' => $client,
                'produits' => $produits,
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération des détails de la commande.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function setCommandeStatusEnvoi(Request $request, $numeroColis) {
        try {
            $commande = Commande::where('numeroColis', $numeroColis)->first();
            if($commande->dateEnvoi != null) {
                return response()->json([
                    'success' => false,
                    'message' => "La commande est déjà en cours d'expédition",
                ], 200);
            } else {
                $commande->dateEnvoi = now();
                $commande->statut = "En expédition";
                $commande->save();

                return response()->json([
                    'success' => true,
                    'message' => 'Date d\'expédition mise à jour avec succès.',
                    'commande' => $commande
                ], 200);
            }
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la mise à jour de la date d\'expédition.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function setCommandeStatusArriver(Request $request, $numeroColis) {
        try {
            $commande = Commande::where('numeroColis', $numeroColis)->first();
            if($commande->dateArriver != null) {
                return response()->json([
                    'success' => false,
                    'message' => "La commande colis est déjà réceptionnée",
                ], 200);
            } else {
                $commande->dateArriver = now();
                $commande->statut = "Réceptionnée";
                $commande->save();

                return response()->json([
                    'success' => true,
                    'message' => 'Date de reception mise à jour avec succès.',
                    'commande' => $commande
                ], 200);
            }
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la mise à jour de la date de reception de la commande',
                'error' => $e->getMessage(),
            ], 500);
        }
    }


    public function setCommandeStatusReception(Request $request, $numeroColis) {
        try {
            $request->validate([
                'nomRecepteur' => 'required|string|max:255',
                'prenomRecepteur' => 'string|max:255',
                'telephoneRecepteur' => 'required|string|max:20',
                'numeroPiece' => 'required|string|max:50',
                'signature' => 'required|string', // Validation de la signature en base64
            ]);
    
            $commande = Commande::where('numeroColis', $numeroColis)->first();
    
            if ($commande->dateReception != null) {
                return response()->json([
                    'success' => false,
                    'message' => "La commande colis est déjà réceptionnée",
                ], 200);
            } else {
                // Décoder la signature Base64 et l'enregistrer comme une image
                $signatureData = base64_decode($request->signature);
                $signaturePath = 'signatures/' . uniqid() . '.png';
                Storage::disk('public')->put($signaturePath, $signatureData);
                $commande->signature = $signaturePath; // Sauvegarder le chemin dans la base de données
    
                // Met à jour les colonnes existantes
                $commande->dateReception = now();
                $commande->statut = "Livrée";
                $commande->nomRecepteur = $request->nomRecepteur;
                $commande->prenomRecepteur = $request->prenomRecepteur;
                $commande->telephoneRecepteur = $request->telephoneRecepteur;
                $commande->numeroPiece = $request->numeroPiece;
    
                $commande->save();
    
                return response()->json([
                    'success' => true,
                    'message' => 'Date de réception par le client mise à jour avec succès.',
                    'commande' => $commande
                ], 200);
            }
    
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la mise à jour de la date de réception.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
    
}
