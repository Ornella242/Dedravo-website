<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Commande;
use App\Models\Expedition;
use App\Models\Facture;
use App\Models\User;
use App\Models\Produit;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class ApiAccueilController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();

        $commandesMoisCourant = Commande::where('user_id', $user->id)
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();

        $commandesMoisDernier = Commande::where('user_id', $user->id)
            ->whereMonth('created_at', now()->subMonth()->month)
            ->whereYear('created_at', now()->subMonth()->year)
            ->count();

        $facturesMoisCourant = Facture::whereHas('commande', function ($query) use ($user) {
                $query->where('user_id', $user->id);
            })
            ->whereMonth('factures.created_at', now()->month)
            ->whereYear('factures.created_at', now()->year)
            ->join('commandes', 'factures.commande_id', '=', 'commandes.id')
            ->sum('commandes.montantCommande');

        $facturesMoisDernier = Facture::whereHas('commande', function ($query) use ($user) {
                $query->where('user_id', $user->id);
            })
            ->whereMonth('factures.created_at', now()->subMonth()->month)
            ->whereYear('factures.created_at', now()->subMonth()->year)
            ->join('commandes', 'factures.commande_id', '=', 'commandes.id')
            ->sum('commandes.montantCommande');

        return response()->json([
            'user' => $user,
            'commandesMoisCourant' => $commandesMoisCourant,
            'commandesMoisDernier' => $commandesMoisDernier,
            'facturesMoisCourant' => $facturesMoisCourant,
            'facturesMoisDernier' => $facturesMoisDernier
        ]);
    }

    public function indexAdmin()
    {
        $clients = User::where('role_id',2)->count();
        $commandesMoisC = Commande::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();

            // Get the first day of the current month
        $firstDayOfCurrentMonth = now()->startOfMonth();

        // Get the last day of the previous month
        $lastDayOfPreviousMonth = $firstDayOfCurrentMonth->subDay();

        // Get the first day of the previous month
        $firstDayOfPreviousMonth = $lastDayOfPreviousMonth->copy()->startOfMonth();
        // Count records from the previous month
        $commandesMoisD = Commande::whereBetween('created_at', [$firstDayOfPreviousMonth, $lastDayOfPreviousMonth])
                            ->count();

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

        // Factures related to Expeditions for the current month
        $facturesExpeditionsMoisC = Facture::whereBetween('factures.created_at', [$firstDayOfCurrentMonth, $lastDayOfCurrentMonth])
            ->join('expeditions', 'factures.expedition_id', '=', 'expeditions.id')
            ->sum('expeditions.montantExpedition');

        // Factures related to Expeditions for the previous month
        $facturesExpeditionsMoisD = Facture::whereBetween('factures.created_at', [$firstDayOfPreviousMonth, $lastDayOfPreviousMonth])
            ->join('expeditions', 'factures.expedition_id', '=', 'expeditions.id')
            ->sum('expeditions.montantExpedition');

        // Total commission for Expeditions for the current month
        $totalCommissionExpeditionsC = Expedition::whereBetween('created_at', [$firstDayOfCurrentMonth, $lastDayOfCurrentMonth])
            ->sum('montantExpedition');

        // Total commission for Expeditions for the previous month
        $totalCommissionExpeditionsD = Expedition::whereBetween('created_at', [$firstDayOfPreviousMonth, $lastDayOfPreviousMonth])
            ->sum('montantExpedition');


        $expeditions = Expedition::latest('created_at')
            ->take(10)
            ->get();

        return response()->json([
            'clients' => $clients,
            'commandesMoisC' => $commandesMoisC,
            'commandesMoisD' => $commandesMoisD,
            'totalCommissionC' => $totalCommissionC,
            'totalCommissionD' => $totalCommissionD,
            'facturesMoisC' => $facturesMoisC,
            'facturesMoisD' => $facturesMoisD,
            'commandes' => $commandes,
            'produits' => $produits,
            'expeditionsMoisC' => $expeditionsMoisC,
            'expeditionsMoisD' => $expeditionsMoisD,
            'facturesExpeditionsMoisC' => $facturesExpeditionsMoisC,
            'facturesExpeditionsMoisD' => $facturesExpeditionsMoisD,
            'totalCommissionExpeditionsC' => $totalCommissionExpeditionsC,
            'totalCommissionExpeditionsD' => $totalCommissionExpeditionsD,
            'expeditions' => $expeditions,
        ]);
    }

    public function indexMembre()
    {
        $clients = User::where('role_id', 2)->count();
        $totalCommandes = Commande::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();
        $commandes = Commande::latest('created_at')
            ->take(10)
            ->get();

        return response()->json([
            'clients' => $clients,
            'totalCommandes' => $totalCommandes,
            'commandes' => $commandes,
        ]);
    }
}
