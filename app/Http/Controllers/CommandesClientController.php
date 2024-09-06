<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Commande;


class CommandesClientController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $commandes = $user->commande->all();
        // dd($commandes);
        return view('dashboard.commandesClient', [
            'commandes' => $commandes,
        ]);
    }

}
