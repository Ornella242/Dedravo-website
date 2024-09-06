<?php


namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Commande;
use App\Models\Expedition;
use Validator;

class ApiStatusController extends Controller
{
    public function updateStatus(Request $request)
    {
        $request->validate([
            'type' => 'required|string|in:envoi,reception,livraison',
            'codes' => 'required|array',
        ]);

        $type = $request->input('type');
        $codes = $request->input('codes');
        $responses = [];

        foreach ($codes as $code) {
            $code = trim($code);
            try {
                if (strpos($code, 'CMD') === 0) {
                    $commande = Commande::where('numeroColis', $code)->firstOrFail();
                    $responses[] = $this->updateCommandeStatus($commande, $type, $code);
                } elseif (strpos($code, 'EXP') === 0) {
                    $expedition = Expedition::where('numeroColis', $code)->firstOrFail();
                    $responses[] = $this->updateExpeditionStatus($expedition, $type, $code);
                } else {
                    $responses[] = [
                        'code' => $code,
                        'status' => 'error',
                        'message' => 'Numéro inconnu.'
                    ];
                }
            } catch (\Exception $e) {
                $responses[] = [
                    'code' => $code,
                    'status' => 'error',
                    'message' => $e->getMessage()
                ];
            }
        }

        return response()->json($responses);
    }



    private function updateCommandeStatus($commande, $type, $code)
    {
        switch ($type) {
            case 'envoi':
                if ($commande->dateEnvoi) {
                    return [
                        'code' => $code,
                        'status' => 'error',
                        'message' => 'La commande a déjà été envoyée.'
                    ];
                }
                if ($commande->dateArriver || $commande->dateReception) {
                    return [
                        'code' => $code,
                        'status' => 'error',
                        'message' => 'La commande ne peut pas être envoyée car elle a déjà été réceptionnée ou livrée.'
                    ];
                }
                $commande->dateEnvoi = now();
                $commande->statut = "En expédition";
                break;
    
            case 'reception':
                if (!$commande->dateEnvoi) {
                    return [
                        'code' => $code,
                        'status' => 'error',
                        'message' => 'La commande doit d\'abord être envoyée avant de pouvoir être réceptionnée.'
                    ];
                }
                if ($commande->dateArriver) {
                    return [
                        'code' => $code,
                        'status' => 'error',
                        'message' => 'La commande a déjà été réceptionnée.'
                    ];
                }
                if ($commande->dateReception) {
                    return [
                        'code' => $code,
                        'status' => 'error',
                        'message' => 'La commande a déjà été livrée.'
                    ];
                }
                $commande->dateArriver = now();
                $commande->statut = "Réceptionnée";
                break;
    
            case 'livraison':
                if (!$commande->dateEnvoi) {
                    return [
                        'code' => $code,
                        'status' => 'error',
                        'message' => 'La commande doit d\'abord être envoyée avant de pouvoir être livrée.'
                    ];
                }
                if (!$commande->dateArriver) {
                    return [
                        'code' => $code,
                        'status' => 'error',
                        'message' => 'La commande doit d\'abord être réceptionnée avant de pouvoir être livrée.'
                    ];
                }
                if ($commande->dateReception) {
                    return [
                        'code' => $code,
                        'status' => 'error',
                        'message' => 'La commande a déjà été livrée.'
                    ];
                }
                $commande->dateReception = now();
                $commande->statut = "Livrée";
                break;
    
            default:
                return [
                    'code' => $code,
                    'status' => 'error',
                    'message' => 'Type de mise à jour inconnu.'
                ];
        }
    
        $commande->save();
        return [
            'code' => $code,
            'status' => 'success',
            'message' => 'Commande mise à jour avec succès.'
        ];
    }
    
    

    private function updateExpeditionStatus($expedition, $type, $code)
    {
        switch ($type) {
            case 'envoi':
                if ($expedition->dateEnvoi) {
                    return [
                        'code' => $code,
                        'status' => 'error',
                        'message' => 'L\'expédition a déjà été envoyée.'
                    ];
                }
                if ($expedition->dateArriver || $expedition->dateReception) {
                    return [
                        'code' => $code,
                        'status' => 'error',
                        'message' => 'L\'expédition ne peut pas être envoyée car elle a déjà été réceptionnée ou livrée.'
                    ];
                }
                $expedition->dateEnvoi = now();
                $expedition->statut = "En expédition";
                break;
    
            case 'reception':
                if (!$expedition->dateEnvoi) {
                    return [
                        'code' => $code,
                        'status' => 'error',
                        'message' => 'L\'expédition doit d\'abord être envoyée avant d\'être réceptionnée.'
                    ];
                }
                if ($expedition->dateArriver) {
                    return [
                        'code' => $code,
                        'status' => 'error',
                        'message' => 'L\'expédition a déjà été réceptionnée.'
                    ];
                }
                if ($expedition->dateReception) {
                    return [
                        'code' => $code,
                        'status' => 'error',
                        'message' => 'L\'expédition a déjà été livrée.'
                    ];
                }
                $expedition->dateArriver = now();
                $expedition->statut = "Réceptionnée";
                break;
    
            case 'livraison':
                if (!$expedition->dateEnvoi) {
                    return [
                        'code' => $code,
                        'status' => 'error',
                        'message' => 'L\'expédition doit d\'abord être envoyée avant d\'être livrée.'
                    ];
                }
                if (!$expedition->dateArriver) {
                    return [
                        'code' => $code,
                        'status' => 'error',
                        'message' => 'L\'expédition doit d\'abord être réceptionnée avant d\'être livrée.'
                    ];
                }
                if ($expedition->dateReception) {
                    return [
                        'code' => $code,
                        'status' => 'error',
                        'message' => 'L\'expédition a déjà été livrée.'
                    ];
                }
                $expedition->dateReception = now();
                $expedition->statut = "Livrée";
                break;
    
            default:
                return [
                    'code' => $code,
                    'status' => 'error',
                    'message' => 'Type d\'action non reconnu.'
                ];
        }
    
        $expedition->save();
        return [
            'code' => $code,
            'status' => 'success',
            'message' => 'Expédition mise à jour avec succès.'
        ];
    }
    

}
