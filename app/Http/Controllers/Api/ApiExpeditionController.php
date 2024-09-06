<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Expedition;
use App\Models\User;

use Illuminate\Support\Facades\Storage;

class ApiExpeditionController extends Controller
{
    public function expeditions() {
        $expeditions = Expedition::join('users', 'expeditions.user_id', '=', 'users.id')
            ->select('expeditions.*', 'users.nom as nom_client', 'users.prenom as prenom_client')
            ->orderBy('expeditions.id', 'desc')
            ->get();
        return response()->json(['expeditions' => $expeditions], 200);
    }


    public function expeditionsEnAttentes()
    {
        $expeditions = Expedition::join('users', 'expeditions.user_id', '=', 'users.id')
            ->select('expeditions.*', 'users.nom as nom_client', 'users.prenom as prenom_client')
            ->whereNotNull('expeditions.dateDepot')
            ->whereNull('expeditions.dateEnvoi')
            ->whereNull('expeditions.dateArriver')
            ->whereNull('expeditions.dateReception')
            ->orderBy('expeditions.id', 'desc')
            ->take(50)
            ->get();

        return response()->json(['expeditions' => $expeditions], 200);
    }


    public function expeditionsEnExpeditions()
    {
        $expeditions = Expedition::join('users', 'expeditions.user_id', '=', 'users.id')
            ->select('expeditions.*', 'users.nom as nom_client', 'users.prenom as prenom_client')
            ->whereNotNull('expeditions.dateDepot')
            ->whereNotNull('expeditions.dateEnvoi')
            ->whereNull('expeditions.dateArriver')
            ->whereNull('expeditions.dateReception')
            ->orderBy('expeditions.id', 'desc')
            ->take(50)
            ->get();

        return response()->json(['expeditions' => $expeditions], 200);
    }

    public function expeditionsReceptionnees()
    {
        $expeditions = Expedition::join('users', 'expedition.user_id', '=', 'users.id')
            ->select('expedition.*', 'users.nom as nom_client', 'users.prenom as prenom_client')
            ->whereNotNull('expedition.dateExpedition')
            ->whereNotNull('expedition.dateEnvoi')
            ->whereNotNull('expedition.dateArriver')
            ->whereNull('expedition.dateReception')
            ->orderBy('expedition.id', 'desc')
            ->take(50)
            ->get();

        return response()->json(['expeditions' => $expeditions], 200);
    }

    public function expedtitionsLivrees()
    {
        $expedtitions = Expedition::join('users', 'expeditions.user_id', '=', 'users.id')
            ->select('expeditions.*', 'users.nom as nom_client', 'users.prenom as prenom_client')
            ->whereNotNull('expeditions.dateDepot')
            ->whereNotNull('expeditions.dateEnvoi')
            ->whereNotNull('expeditions.dateArriver')
            ->whereNotNull('expeditions.dateReception')
            ->orderBy('expeditions.id', 'desc')
            ->take(50)
            ->get();

        return response()->json(['expeditions' => $expeditions], 200);
    }


    
    public function detailsExpeditions($id)
    {
        try {
            $expedition = Expedition::where('numeroColis', $id)->first();
            $client = User::where('id', $expedition->user_id)->first();

            return response()->json([
                'success' => true,
                'expedition' => $expedition,
                'client' => $client,
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => "Erreur lors de la récupération des détails de l'expédition.",
                'error' => $e->getMessage(),
            ], 500);
        }
    }
    

    public function setExpeditionStatusEnvoi(Request $request, $numeroColis) {
        try {
            $expedition = Expedition::where('numeroColis', $numeroColis)->first();
    
            if($expedition->dateEnvoi != null) {
                return response()->json([
                    'success' => false,
                    'message' => "L'expédition est déjà en cours",
                ], 200);
            } else {
                $expedition->dateEnvoi = now();
                $expedition->statut = "En expédition";
                $expedition->save();
    
                return response()->json([
                    'success' => true,
                    'message' => 'Date d\'expédition mise à jour avec succès.',
                    'expedition' => $expedition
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
    

    public function setExpeditionStatusArriver(Request $request, $numeroColis) {
        try {
            $expedition = Expedition::where('numeroColis', $numeroColis)->first();
    
            if($expedition->dateArriver != null) {
                return response()->json([
                    'success' => false,
                    'message' => "L'expédition est déjà réceptionnée",
                ], 200);
            } else {
                $expedition->dateArriver = now();
                $expedition->statut = "Réceptionnée";
                $expedition->save();
    
                return response()->json([
                    'success' => true,
                    'message' => 'Date d\'arrivée mise à jour avec succès.',
                    'expedition' => $expedition
                ], 200);
            }
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la mise à jour de la date d\'arrivée.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
    


    public function setExpeditionStatusReception(Request $request, $numeroColis) {
        $request->validate([
            'nomRecepteur' => 'required|string|max:255',
            'prenomRecepteur' => 'required|string|max:255',
            'telephoneRecepteur' => 'required|string|max:20',
            'numeroPiece' => 'required|string|max:50',
            'signature' => 'required|string', // Validation de la signature en base64
        ]);
    
        try {
            $expedition = Expedition::where('numeroColis', $numeroColis)->first();
    
            if($expedition->dateReception != null) {
                return response()->json([
                    'success' => false,
                    'message' => "L'expédition est déjà réceptionnée",
                ], 200);
            } else {
                // Décoder la signature Base64 et l'enregistrer comme une image
                $signatureData = base64_decode($request->signature);
                $signaturePath = 'signatures/' . uniqid() . '.png';
                Storage::disk('public')->put($signaturePath, $signatureData);
                $expedition->signature = $signaturePath; // Sauvegarder le chemin dans la base de données

                $expedition->dateReception = now();
                $expedition->statut = "Livrée";
                $expedition->nomRecepteur = $request->nomRecepteur;
                $expedition->prenomRecepteur = $request->prenomRecepteur;
                $expedition->telephoneRecepteur = $request->telephoneRecepteur;
                $expedition->numeroPiece = $request->numeroPiece;
    
                $expedition->save();
    
                return response()->json([
                    'success' => true,
                    'message' => 'Date de réception par le client mise à jour avec succès.',
                    'expedition' => $expedition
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
