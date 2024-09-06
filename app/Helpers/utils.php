<?php

    use App\Models\User;
    use App\Models\Facture;
    use Carbon\Carbon;
    use App\Models\Expedition;
    use App\Models\Commande;
    use App\Models\Taux;
    use Illuminate\Support\Facades\Hash;
    use Illuminate\Support\Facades\Crypt;


    if (!function_exists('getListClient')) {
        function getListClient()
        {
            $users = User::where('role_id', 2)
            ->where('typeUser', 'particulier')
            ->get();
            return $users;
        }
    }

    if (!function_exists('getListEntreprise')) {
        function getListEntreprise()
        {
            $users = User::where('role_id', 2)
             ->where('typeUser', 'entreprise')
             ->get();

            return $users;
        }
    }


    // function getProfilePic($pic) {
    //     return file(storage_path('app/public/profil/' . $pic));
    // }

    function crypt_id($id) {
        $crypted_id = Crypt::encryptString($id);
        return ( $crypted_id);
    }

    function decrypt_id($id) {
        $decrypted_id= Crypt::decryptString($id);
        return ( $decrypted_id);
    }

    function isEncrypted($string) {
        try {
            $decrypted = decrypt_id($string);
            return true;
        } catch (\Illuminate\Contracts\Encryption\DecryptException $e) {
            return false;
        }
    }

    if (!function_exists('getLastNumeroCommande')) {
        function getLastNumeroCommande()
        {
            $lastCommande = Commande::orderBy('numero_commande', 'desc')->first();
            if ($lastCommande) {
                $lastNumero = (int) $lastCommande->numero_commande;
                $newNumero = str_pad($lastNumero + 1, 5, '0', STR_PAD_LEFT);
                return $newNumero;
            } else {
                return '00001';
            }
        }
    }

    if (!function_exists('getLastNumeroExpedition')) {
        function getLastNumeroExpedition()
        {
            $lastExpedition = Expedition::orderBy('numero_expedition', 'desc')->first();
            if ($lastExpedition) {
                $lastNumero = (int) $lastExpedition->numero_expedition;
                $newNumero = str_pad($lastNumero + 1, 5, '0', STR_PAD_LEFT);
                return $newNumero;
            } else {
                return '00001';
            }
        }
    }

    if (!function_exists('getLastNumeroFacture')) {
        function getLastNumeroFacture()
        {
            $lastFacture = Facture::orderBy('numero', 'desc')->first();
            if ($lastFacture) {
                $lastNumero = (int) $lastFacture->numero;
                $newNumero = str_pad($lastNumero + 1, 5, '0', STR_PAD_LEFT);
                return $newNumero;
            } else {
                return '00001';
            }
        }
    }


    if (!function_exists('formatDate')) {
        function formatDate($date, $format = 'd/m/Y')
        {
            return Carbon::parse($date)->format($format);
        }
    }

    if (!function_exists('getFacture')) {
        function getFacture($commande_id)
        {
            $facture = Facture::where('commande_id', $commande_id)->first();
            return $facture;
        }
    }


    if (!function_exists('getFactureExpedition')) {
        function getFactureExpedition($expedition_id)
        {
            $facture = Facture::where('expedition_id', $expedition_id)->first();
            return $facture;
        }
    }



    function calculCommission($total, $poids) {
        // Récupérer les règles de commission pour les commandes
        $tauxCommandes = Taux::where('nom', 'Commandes')->get();

        // Trouver la règle applicable pour les commandes
        $tauxCommandeApplicable = null;
        foreach ($tauxCommandes as $taux) {
            if ($taux->signe == '<=' && $total <= $taux->montant) {
                $tauxCommandeApplicable = $taux;
                break;
            } elseif ($taux->signe == '>' && $total > $taux->montant) {
                $tauxCommandeApplicable = $taux;
            }
        }

        // Récupérer la règle de commission pour la livraison
        $tauxLivraison = Taux::where('nom', 'Livraison')->first();

        if ($tauxCommandeApplicable) {
            $commissionCommande = 0;

            // Calculer la commission de commande
            if ($tauxCommandeApplicable->signe == '<=') {
                $commissionCommande = $tauxCommandeApplicable->montantTaux;
            } elseif ($tauxCommandeApplicable->signe == '>') {
                $commissionCommande = ($tauxCommandeApplicable->montantTaux / 100) * $total;
            }

            // Calculer la commission de livraison
            $commissionLivraison = 0;
            if ($poids && $tauxLivraison) {
                $commissionLivraison = $tauxLivraison->montant * $poids;
            }

            // Somme des commissions
            $commissionTotale = $commissionCommande + $commissionLivraison;

            return [
                'commande_id' => $tauxCommandeApplicable->id,
                'livraison_id' => $tauxLivraison ? $tauxLivraison->id : null,
                'commission' => $commissionTotale,
                'commissionCommande' => $commissionCommande,
                'commissionLivraison' => $commissionLivraison,
            ];
        } else {
            return [
                'commande_id' => null,
                'livraison_id' => $tauxLivraison ? $tauxLivraison->id : null,
                'commission' => $tauxLivraison ? $tauxLivraison->montant * $poids : 0,
                'commissionCommande' => 0,
                'commissionLivraison' => 0,
            ];
        }
    }



    function generateNumeroColis() {
        $characters = '0123456789';
        $charactersLength = strlen($characters);
        $randomString = '';
        for ($i = 0; $i < 10; $i++) {
            $randomString .= $characters[rand(0, $charactersLength - 1)];
        }
        return $randomString;
    }


    function countCommandes() {
        $count = Commande::whereNotNull('dateCommande')
            ->whereNull('dateEnvoi')
            ->whereNull('dateArriver')
            ->whereNull('dateReception')
            ->count();

        return $count;
    }

    function countCommandesEnAttentes() {
        $count = Commande::whereNotNull('dateCommande')
            ->whereNull('dateEnvoi')
            ->whereNull('dateArriver')
            ->whereNull('dateReception')
            ->count();

        return $count;
    }

    // Fonction pour retourner le nombre de commandes en expéditions
    function countCommandesEnExpeditions() {
        $count = Commande::whereNotNull('dateCommande')
            ->whereNotNull('dateEnvoi')
            ->whereNull('dateArriver')
            ->whereNull('dateReception')
            ->count();

        return $count;
    }

    // Fonction pour retourner le nombre de commandes réceptionnées
    function countCommandesReceptionnees() {
        $count = Commande::whereNotNull('dateCommande')
            ->whereNotNull('dateEnvoi')
            ->whereNotNull('dateArriver')
            ->whereNull('dateReception')
            ->count();

        return $count;
    }

    // Fonction pour retourner le nombre de commandes livrees
    function countCommandesLivrees() {
        $count = Commande::whereNotNull('dateCommande')
            ->whereNotNull('dateEnvoi')
            ->whereNotNull('dateArriver')
            ->whereNotNull('dateReception')
            ->count();

        return $count;
    }


    function getTauxInfo($id) {
        $tauxInfo = Taux::where('id', $id)->first();
        return $tauxInfo;
    }


    function convertirEuroEnFrancCFA($montantEnEuro) {
        $tauxDeChange = 660;
        return $montantEnEuro * $tauxDeChange;
    }


    function separateurMilliers($nombre) {
        return number_format($nombre, 0, ',', ' ');
    }

    function verifierNumeroAvecPlus($numero) {
        // Vérifier si le numéro commence par le mot "plus"
        if (strpos($numero, '+') !== 0) {
            // Ajouter "plus" devant le numéro s'il n'est pas déjà présent
            $numero = '+' . $numero;
        }
        return $numero;
    }

    function getStatusCommande($commande_id) {
        $commande = Commande::find($commande_id);
    
        if (!$commande) {
            return 'Commande non trouvée';
        }
    
        if (!is_null($commande->dateCommande) && is_null($commande->dateEnvoi) && is_null($commande->dateArriver) && is_null($commande->dateReception)) {
            return 'En attente';
        }
    
        if (!is_null($commande->dateCommande) && !is_null($commande->dateEnvoi) && is_null($commande->dateArriver) && is_null($commande->dateReception)) {
            return 'En expédition';
        }
    
        if (!is_null($commande->dateCommande) && !is_null($commande->dateEnvoi) && !is_null($commande->dateArriver) && is_null($commande->dateReception)) {
            return 'Réceptionnée';
        }
    
        if (!is_null($commande->dateCommande) && !is_null($commande->dateEnvoi) && !is_null($commande->dateArriver) && !is_null($commande->dateReception)) {
            return 'Livrée';
        }
    
        return 'Statut inconnu';
    }


    function getStatusExpedition($expedition_id) {
        $expedition = Expedition::find($expedition_id);
    
        if (!$expedition) {
            return 'Expedition non trouvée';
        }
    
        if (!is_null($expedition->dateDepot) && is_null($expedition->dateEnvoi) && is_null($expedition->dateArriver) && is_null($expedition->dateReception)) {
            return 'En attente';
        }
    
        if (!is_null($expedition->dateDepot) && !is_null($expedition->dateEnvoi) && is_null($expedition->dateArriver) && is_null($expedition->dateReception)) {
            return 'En expédition';
        }
    
        if (!is_null($expedition->dateDepot) && !is_null($expedition->dateEnvoi) && !is_null($expedition->dateArriver) && is_null($expedition->dateReception)) {
            return 'Réceptionnée';
        }
    
        if (!is_null($expedition->dateDepot) && !is_null($expedition->dateEnvoi) && !is_null($expedition->dateArriver) && !is_null($expedition->dateReception)) {
            return 'Livrée';
        }
    
        return 'Statut inconnu';
    }



    
    function countExpeditions() {
        $count = Expedition::whereNotNull('dateDepot')
            ->whereNull('dateEnvoi')
            ->whereNull('dateArriver')
            ->whereNull('dateReception')
            ->count();

        return $count;
    }

    function countExpeditionsEnAttentes() {
        $count = Expedition::whereNotNull('dateDepot')
            ->whereNull('dateEnvoi')
            ->whereNull('dateArriver')
            ->whereNull('dateReception')
            ->count();

        return $count;
    }

    // Fonction pour retourner le nombre de Expeditions en expéditions
    function countExpeditionsEnExpeditions() {
        $count = Expedition::whereNotNull('dateDepot')
            ->whereNotNull('dateEnvoi')
            ->whereNull('dateArriver')
            ->whereNull('dateReception')
            ->count();

        return $count;
    }

    // Fonction pour retourner le nombre de Expeditions réceptionnées
    function countExpeditionsReceptionnees() {
        $count = Expedition::whereNotNull('dateDepot')
            ->whereNotNull('dateEnvoi')
            ->whereNotNull('dateArriver')
            ->whereNull('dateReception')
            ->count();

        return $count;
    }

    // Fonction pour retourner le nombre de Expeditions livrees
    function countExpeditionsLivrees() {
        $count = Expedition::whereNotNull('dateDepot')
            ->whereNotNull('dateEnvoi')
            ->whereNotNull('dateArriver')
            ->whereNotNull('dateReception')
            ->count();

        return $count;
    }


    function badgeStatus($status) {
        $statusClasses = [
            "En attente" => "badge badge-warning",
            "En expédition" => "badge badge-info",
            "Réceptionnée" => "badge badge-primary",
            "Livrée" => "badge badge-success",
        ];
    
        $class = isset($statusClasses[$status]) ? $statusClasses[$status] : "badge badge-secondary";
        return "<span style='font-size: 12px; font-weight: bold' class='$class'>$status</span>";
    }


    function messageStatus($status, $vue = false) {
        switch ($status) {
            case 'En attente':
                $messageStatus = "En attente";
                break;
            case 'En expédition':
                $messageStatus = "En cours d'acheminement";
                break;
            case 'Réceptionnée':
                $messageStatus = "Disponible en agence";
                break;
            case 'Livrée':
                $messageStatus = $vue ? "Livré" : "Livrée";
                break;

            default:
                $messageStatus = "Introuvable";
                break;
        }

        return $messageStatus;
    }
    

