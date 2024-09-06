<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;

class ProfilController extends Controller
{
    public function profil() {
        $user_id = Auth::user()->id;
        $user = User::where('id', $user_id)->first();
        return view('dashboard.profile')->with("user", $user);
    }


    public function modifierProfil(Request $request) {
        $user = Auth::user();

        $request->validate([
            'prenom' => 'required|string|max:255',
            'nom' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            'adresse' => 'nullable|string|max:255',
            'numero' => 'nullable|string|max:255',
        ]);

        // Update the user's profile
        $user->prenom = $request->input('prenom');
        $user->nom = $request->input('nom');
        $user->email = $request->input('email');
        $user->adresse = $request->input('adresse');
        $user->numero = $request->input('numero');
        /** @var \App\Models\User $user **/
        $user->save();

        // Redirect back with a success message
        return back()->with('success', 'Profil mis à jour avec succès.');
    }


    public function modifierMdp(Request $request)
    {
        $request->validate([
            'old_password' => 'required',
            'new_password' => 'required|string|min:8|confirmed',
        ]);

        $user = Auth::user();

        if (!Hash::check($request->old_password, $user->password)) {
            return back()->withErrors(['old_password' => 'Le mot de passe actuel est incorrect.']);
        }

        $user->password = Hash::make($request->new_password);
        /** @var \App\Models\User $user **/
        $user->save();

        return back()->with('success', 'Mot de passe mis à jour avec succès.');
    }
}
