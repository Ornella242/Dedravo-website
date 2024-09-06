<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Commande;
use App\Models\Expedition;
use App\Models\Facture;
use App\Models\User;
use App\Models\Produit;
use Illuminate\Support\Facades\Auth;



class AccueilController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $commandes  = Commande::where('user_id', $user->id)->count();
        if($commandes >0){
            $commandesEnAttente  = Commande::where('user_id', $user->id)->get();
            $derniereCommande = $commandesEnAttente->sortByDesc('created_at')->first();
            $statutDerniereCommande = messageStatus($derniereCommande->statut);
        }else{
            $statutDerniereCommande = "Aucune commande";
        }

        // Get the first and last day of the current month
        $firstDayOfCurrentMonth = now()->startOfMonth();
        $lastDayOfCurrentMonth = now()->endOfMonth();

        // Get the first and last day of the previous month
        $firstDayOfPreviousMonth = $firstDayOfCurrentMonth->copy()->subMonth()->startOfMonth();
        $lastDayOfPreviousMonth = $firstDayOfCurrentMonth->copy()->subMonth()->endOfMonth();

        // Commandes for the current month
        $commandesMoisCourant = Commande::where('user_id', $user->id)
            ->whereBetween('created_at', [$firstDayOfCurrentMonth, $lastDayOfCurrentMonth])
            ->count();

        // Commandes for the previous month
        $commandesMoisDernier = Commande::where('user_id', $user->id)
            ->whereBetween('created_at', [$firstDayOfPreviousMonth, $lastDayOfPreviousMonth])
            ->count();

            $totalCommande = $commandesMoisCourant - $commandesMoisDernier;
            // if($commandesMoisCourant > $commandesMoisDernier){
            // }else{
            //     $totalCommande = $commandesMoisDernier - $commandesMoisCourant;
            // }

        // Factures for the current month
        $facturesMoisCourant = Facture::whereHas('commande', function ($query) use ($user) {
                $query->where('user_id', $user->id);
            })
            ->whereBetween('factures.created_at', [$firstDayOfCurrentMonth, $lastDayOfCurrentMonth])
            ->join('commandes', 'factures.commande_id', '=', 'commandes.id')
            ->sum('commandes.montantCommande');

        // Factures for the previous month
        $facturesMoisDernier = Facture::whereHas('commande', function ($query) use ($user) {
                $query->where('user_id', $user->id);
            })
            ->whereBetween('factures.created_at', [$firstDayOfPreviousMonth, $lastDayOfPreviousMonth])
            ->join('commandes', 'factures.commande_id', '=', 'commandes.id')
            ->sum('commandes.montantCommande');

            $totalFacture = $facturesMoisCourant - $facturesMoisDernier;
        // if($facturesMoisCourant > $facturesMoisDernier){
        // }else{
        //     $totalFacture = $facturesMoisDernier - $facturesMoisCourant;
        // }

        // Expeditions in progress (not yet received)
        $expeditionsEnAttente = Expedition::where('user_id', $user->id)
            ->whereNull('dateReception')
            ->get();

        // Get the status of the last expedition
        if (!$expeditionsEnAttente->isEmpty()) {
            $derniereExpedition = $expeditionsEnAttente->sortByDesc('created_at')->first();
            $statutDerniereExpedition = messageStatus($derniereExpedition->statut);
        } else {
            $statutDerniereExpedition = "Aucune expédition";
        }

        // Expeditions for the current month
        $expeditionsMoisCourant = Expedition::where('user_id', $user->id)
            ->whereBetween('created_at', [$firstDayOfCurrentMonth, $lastDayOfCurrentMonth])
            ->count();

        // Expeditions for the previous month
        $expeditionsMoisDernier = Expedition::where('user_id', $user->id)
            ->whereBetween('created_at', [$firstDayOfPreviousMonth, $lastDayOfPreviousMonth])
            ->count();

            $totalExpedition = $expeditionsMoisCourant - $expeditionsMoisDernier;
        // if($expeditionsMoisCourant > $expeditionsMoisDernier){
        // }else{
        //     $totalExpedition = $expeditionsMoisDernier - $expeditionsMoisCourant;
        // }

        // Factures related to Expeditions for the current month
        $facturesExpeditionsMoisCourant = Facture::whereHas('expedition', function ($query) use ($user) {
                $query->where('user_id', $user->id);
            })
            ->whereBetween('factures.created_at', [$firstDayOfCurrentMonth, $lastDayOfCurrentMonth])
            ->join('expeditions', 'factures.expedition_id', '=', 'expeditions.id')
            ->sum('expeditions.montantExpedition');

        // Factures related to Expeditions for the previous month
        $facturesExpeditionsMoisDernier = Facture::whereHas('expedition', function ($query) use ($user) {
                $query->where('user_id', $user->id);
            })
            ->whereBetween('factures.created_at', [$firstDayOfPreviousMonth, $lastDayOfPreviousMonth])
            ->join('expeditions', 'factures.expedition_id', '=', 'expeditions.id')
            ->sum('expeditions.montantExpedition');

            $totalFactureExpedition = $facturesExpeditionsMoisCourant - $facturesExpeditionsMoisDernier;
        // if($facturesExpeditionsMoisCourant > $facturesExpeditionsMoisDernier){
        // }else{
        //     $totalFactureExpedition = $facturesExpeditionsMoisDernier - $facturesExpeditionsMoisCourant;
        // }
        return view('dashboard.accueil', [
            'user' => $user,
            'commandesMoisCourant' => $commandesMoisCourant,
            'commandesMoisDernier' => $commandesMoisDernier,
            'facturesMoisCourant' => $facturesMoisCourant,
            'facturesMoisDernier' => $facturesMoisDernier,
            'commandesEnAttente'=> $commandesEnAttente ?? array(),
            'statutDerniereCommande' => $statutDerniereCommande,
            'totalFacture' => $totalFacture,
            'totalCommande' => $totalCommande,
            'totalExpedition' => $totalExpedition,
            'totalFactureExpedition' => $totalFactureExpedition,
            'expeditionsMoisCourant' => $expeditionsMoisCourant,
            'expeditionsMoisDernier' => $expeditionsMoisDernier,
            'facturesExpeditionsMoisCourant' => $facturesExpeditionsMoisCourant,
            'facturesExpeditionsMoisDernier' => $facturesExpeditionsMoisDernier,
            'expeditionsEnAttente'=> $expeditionsEnAttente,
            'statutDerniereExpedition' => $statutDerniereExpedition
        ]);
    }

    public function indexAdmin(){
        $clients = User::where('role_id',2)->count();
        $commandesMoisC = Commande::whereMonth('created_at', now()->month)
                               ->whereYear('created_at', now()->year)
                               ->count();

        $firstDayOfCurrentMonth = now()->startOfMonth();
        $lastDayOfPreviousMonth = $firstDayOfCurrentMonth->subDay();

        // Get the first day of the previous month
        $firstDayOfPreviousMonth = $lastDayOfPreviousMonth->copy()->startOfMonth();
        // Count records from the previous month
        $commandesMoisD = Commande::whereBetween('created_at', [$firstDayOfPreviousMonth, $lastDayOfPreviousMonth])
                        ->count();

         $totalCommandes = $commandesMoisC - $commandesMoisD;
        // if($commandesMoisC > $commandesMoisD){
        // }else{
        //     $totalCommandes = $commandesMoisD - $commandesMoisC;
        // }
        // Get the first day of the current month and the last day of the current month
        $firstDayOfCurrentMonth = now()->startOfMonth();
        $lastDayOfCurrentMonth = now()->endOfMonth();

        // Sum for the current month
        $facturesMoisC = Facture::whereBetween('factures.created_at', [$firstDayOfCurrentMonth, $lastDayOfCurrentMonth])
            ->join('commandes', 'factures.commande_id', '=', 'commandes.id')
            ->sum('commandes.montantCommande');

        // Get the first day of the previous month and the last day of the previous month
        $firstDayOfPreviousMonth = $firstDayOfCurrentMonth->copy()->subMonth()->startOfMonth();
        $lastDayOfPreviousMonth = $firstDayOfCurrentMonth->copy()->subMonth()->endOfMonth();

        // Sum for the previous month
        $facturesMoisD = Facture::whereBetween('factures.created_at', [$firstDayOfPreviousMonth, $lastDayOfPreviousMonth])
            ->join('commandes', 'factures.commande_id', '=', 'commandes.id')
            ->sum('commandes.montantCommande');
            $totalfactures = $facturesMoisC - $facturesMoisD;
            // dd($totalfactures );
            // if($facturesMoisC > $facturesMoisD){
            //     $totalfactures = $facturesMoisC - $facturesMoisD;
            // }else{
            //     $totalfactures = $facturesMoisD - $facturesMoisC;
            // }
            // Get the first and last day of the current month
        $firstDayOfCurrentMonth = now()->startOfMonth();
        $lastDayOfCurrentMonth = now()->endOfMonth();

        // Total commission for the current month
        $totalCommissionC = Commande::whereBetween('commandes.created_at', [$firstDayOfCurrentMonth, $lastDayOfCurrentMonth])
            ->sum('commandes.commission');

        // Get the first and last day of the previous month
        $firstDayOfPreviousMonth = $firstDayOfCurrentMonth->copy()->subMonth()->startOfMonth();
        $lastDayOfPreviousMonth = $firstDayOfCurrentMonth->copy()->subMonth()->endOfMonth();

        // Total commission for the previous month
        $totalCommissionD = Commande::whereBetween('commandes.created_at', [$firstDayOfPreviousMonth, $lastDayOfPreviousMonth])
            ->sum('commandes.commission');

            $totalCommission = $totalCommissionC - $totalCommissionD;
            // if($totalCommissionC > $totalCommissionD){
            // }else{
            //     $totalCommission = $totalCommissionD - $totalCommissionC;
            // }
        $commandes = Commande::latest('created_at')
            ->take(10)
            ->get();


        $produits = Produit::all();

        // Get the first and last day of the current month
        $firstDayOfCurrentMonth = now()->startOfMonth();
        $lastDayOfCurrentMonth = now()->endOfMonth();

        // Expeditions for the current month
        $expeditionsMoisC = Expedition::whereBetween('created_at', [$firstDayOfCurrentMonth, $lastDayOfCurrentMonth])
            ->count();

        // Expeditions for the previous month
        $firstDayOfPreviousMonth = $firstDayOfCurrentMonth->copy()->subMonth()->startOfMonth();
        $lastDayOfPreviousMonth = $firstDayOfCurrentMonth->copy()->subMonth()->endOfMonth();
        $expeditionsMoisD = Expedition::whereBetween('created_at', [$firstDayOfPreviousMonth, $lastDayOfPreviousMonth])
            ->count();

            $totalexpeditions = $expeditionsMoisC - $expeditionsMoisD;
            // if($expeditionsMoisC > $expeditionsMoisD){
            // }else{
            //     $totalexpeditions = $expeditionsMoisD - $expeditionsMoisC;
            // }
        // Factures related to Expeditions for the current month
        $facturesExpeditionsMoisC = Facture::whereBetween('factures.created_at', [$firstDayOfCurrentMonth, $lastDayOfCurrentMonth])
            ->join('expeditions', 'factures.expedition_id', '=', 'expeditions.id')
            ->sum('expeditions.montantExpedition');

        // Factures related to Expeditions for the previous month
        $facturesExpeditionsMoisD = Facture::whereBetween('factures.created_at', [$firstDayOfPreviousMonth, $lastDayOfPreviousMonth])
            ->join('expeditions', 'factures.expedition_id', '=', 'expeditions.id')
            ->sum('expeditions.montantExpedition');

            $totalFacturesExpeditions = $facturesExpeditionsMoisC - $facturesExpeditionsMoisD;
            // if($facturesExpeditionsMoisC > $facturesExpeditionsMoisD){
            // }else{
            //     $totalFacturesExpeditions = $facturesExpeditionsMoisD - $facturesExpeditionsMoisC;
            // }
        // Total commission for Expeditions for the current month
        $totalCommissionExpeditionsC = Expedition::whereBetween('created_at', [$firstDayOfCurrentMonth, $lastDayOfCurrentMonth])
            ->sum('montantExpedition');

        // Total commission for Expeditions for the previous month
        $totalCommissionExpeditionsD = Expedition::whereBetween('created_at', [$firstDayOfPreviousMonth, $lastDayOfPreviousMonth])
            ->sum('montantExpedition');


        $expeditions = Expedition::latest('created_at')
                     ->take(10)
                     ->get();

        return view('dashboard.accueil', [
                'clients' => $clients,

                'commandes' => $commandes,
                'commandesMoisC' => $commandesMoisC,
                'commandesMoisD' => $commandesMoisD,
                'expeditionsMoisC' => $expeditionsMoisC,
                'expeditionsMoisD' => $expeditionsMoisD,
                'totalCommissionC' => $totalCommissionC,
                'totalCommissionD' => $totalCommissionD,
                'produits' => $produits,
                'totalfactures' => $totalfactures,
                'totalCommandes' => $totalCommandes,
                'totalCommission'=> $totalCommission,
                'totalexpeditions' => $totalexpeditions,
                'totalFacturesExpeditions' => $totalFacturesExpeditions,
                'facturesMoisC' => $facturesMoisC,
                'facturesMoisD' => $facturesMoisD,
                'facturesExpeditionsMoisC' => $facturesExpeditionsMoisC,
                'facturesExpeditionsMoisD' => $facturesExpeditionsMoisD,
                'totalCommissionExpeditionsC' => $totalCommissionExpeditionsC,
                'totalCommissionExpeditionsD' => $totalCommissionExpeditionsD,
                'expeditions' => $expeditions,
        ]);

    }

    public function indexMembre(){

        $clients = User::where('role_id',2)->count();
        $totalCommandes= Commande::whereMonth('created_at', now()->month)
                               ->whereYear('created_at', now()->year)
                               ->count();

        $commandes = Commande::latest('created_at')
                     ->take(10)
                     ->get();

        $expeditions = Expedition::latest('created_at')
                     ->take(10)
                     ->get();



        return view('dashboard.accueil', [
            'clients' => $clients,
            'totalCommandes' => $totalCommandes,
            'commandes' => $commandes,
            'expeditions' => $expeditions,
    ]);
    }
}
