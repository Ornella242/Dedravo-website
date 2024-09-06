<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use App\Http\Requests\RegistrationRequest;
use App\Models\User;
use App\Models\Role;
Use Illuminate\Support\Str;
use App\Mail\VerificationCodeEmail;
use App\Mail\PasswordEmail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use App\Exports\UsersExport;
use Maatwebsite\Excel\Facades\Excel;

class UserController extends Controller
{
    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        // dd($request);

        if($request->typeUser == "particulier"){

        $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'numero' => 'required',
            "password"=> [
                "required",
                "string",
                "min:8",
                "confirmed",
                "regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[$@$!%*?&]?)[A-Za-z\d$@$!%*?&]{8,}$/", // Au moins une minuscule, une majuscule et un chiffre, 8 caractères minimum
            ],
             'terms' => 'accepted',
             'typeUser' => 'required',
        ]);

        // Récupération des données du formulaire
        $nom = $request->input('nom');
        $prenom = $request->input('prenom');
        $email = $request->input('email');
        $numero = $request->input('numero');
        $password = $request->input('password');
        $typeUser = $request->input('typeUser');

            // Créer un nouvel utilisateur avec les données validées
            $user = User::create([
                'nom' => $nom,
                'prenom' => $prenom,
                'email' => $email,
                'numero' => $numero,
                'password' => bcrypt($password),
                'typeUser' =>$typeUser,
                'role_id' => 2,
            ]);
            // dd($user);
            // Générer un code de vérification unique
            $verificationCode = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);

            // Enregistrer le code de vérification avec l'utilisateur
            $user->verification_code = $verificationCode;
            // dd($verificationCode);
            $user->save();
           $request->session()->put('email', $user->email);

            // Envoyer l'email de vérification avec le code
            Mail::to($user->email)->send(new VerificationCodeEmail($verificationCode));

            // Rediriger l'utilisateur vers une page de confirmation ou un message de réussite
            return redirect()->route('verification.form');
        }
        elseif($request->typeUser == "entreprise")
        {
        $request->validate([
            'nom' => 'required|string|max:255',
            'ifu' => 'required|numeric|digits:13',
            'email' => 'required|email|unique:users',
            'numero' => 'required',
            "password"=> [
                "required",
                "string",
                "min:8",
                "confirmed",
                "regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[$@$!%*?&]?)[A-Za-z\d$@$!%*?&]{8,}$/", // Au moins une minuscule, une majuscule et un chiffre, 8 caractères minimum
            ],
             'terms' => 'accepted',
             'typeUser' => 'required',

        ]);

        //  dd($request->all());
        // Récupération des données du formulaire
        $nom = $request->input('nom');
        $ifu = $request->input('ifu');
        $email = $request->input('email');
        $numero = $request->input('numero');
        $password = $request->input('password');
        $typeUser = $request->input('typeUser');


        $user = User::create([
            'nom' => $nom,
            'ifu' => $ifu,
            'email' => $email,
            'numero' => $numero,
            'password' => bcrypt($password),
            'typeUser' => $typeUser,
            'role_id' => 2,
        ]);
        //   dd($user);
            // Générer un code de vérification unique
            $verificationCode = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);

            // Enregistrer le code de vérification avec l'utilisateur
            $user->verification_code = $verificationCode;
            // dd($verificationCode);
            $user->save();
            $request->session()->put('email', $user->email);
            // Envoyer l'email de vérification avec le code
            Mail::to($user->email)->send(new VerificationCodeEmail($verificationCode));

            // Rediriger l'utilisateur vers une page de confirmation ou un message de réussite
            return redirect()->route('verification.form');
        }
    }


    private function generatePassword($length = 8) {
        $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $charactersLength = strlen($characters);
        $randomPassword = '';
        for ($i = 0; $i < $length; $i++) {
            $randomPassword .= $characters[rand(0, $charactersLength - 1)];
        }
        return $randomPassword;
    }

    public function ajouterUser(Request $request){

         /** @var \App\Models\User $user */
         $user = auth()->user();
         // Vérification des permissions de l'utilisateur
      if ($user->hasPermission('ajout_des_utilisateurs')) {
        $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'role_id' => 'required|integer|exists:roles,id',
            'numero' => 'required|numeric',
        ]);

        // Génération d'un mot de passe aléatoire
        $randomPassword = $this->generatePassword();

        // Création d'un nouvel utilisateur
        $user = new User();
        $user->nom = $request->input('nom');
        $user->prenom = $request->input('prenom');
        $user->email = $request->input('email');
        $user->role_id = $request->input('role_id');
        $user->numero = $request->input('numero');
        $user->password = Hash::make($randomPassword); // Hachage du mot de passe

        // Sauvegarder le nouvel utilisateur
        $user->save();
        try {
            Mail::to($user->email)->send(new PasswordEmail($user, $randomPassword));
            // Redirection avec un message de succès
            return redirect()->route('listUsers')->with('success', 'Utilisateur créé avec succès! Le mot de passe a été envoyé par email.');
        } catch (\Exception $e) {
            // Gestion des exceptions et affichage d'un message d'erreur
            Log::error('Erreur lors de l\'envoi de l\'email : ' . $e->getMessage());
            return redirect()->route('listUsers')->with('error', 'Utilisateur créé mais une erreur est survenue lors de l\'envoi de l\'email : ' . $e->getMessage());
        }

        // return redirect()->route('listUsers')->with('error', 'Vous n\'avez pas la permission de créer un utilisateur.');

      }else{
         return redirect()->route('listUsers')->with('error', 'Vous n\'avez pas la permission d\'ajouter un utilisateur');

      }

    }

    public function listUsers(){

        /** @var \App\Models\User $user */
            $user = auth()->user();
            // Vérification des permissions de l'utilisateur
        if ($user->hasPermission('lecture_des_utilisateurs')) {
            $roleClientId = 2;
            $users = User::with('role')->where('role_id', '!=', $roleClientId)->get();
            $roles = Role::get()->where('id', '!=', 2);
            return view('dashboard.utilisateurs')->with([
                'users' => $users,
                'roles' => $roles
            ]);
        }else{
            // Retourner une réponse d'erreur ou rediriger l'utilisateur
            return redirect()->route('listUsers')->with('error', 'Vous n\'avez pas la permission de voir un utilisateur.');
        }

    }

    public function modifierUser(Request $request, $id){
        /** @var \App\Models\User $user */
        $user = auth()->user();
           // Vérification des permissions de l'utilisateur
        if ($user->hasPermission('modification_des_utilisateurs')) {

        $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'adresse' => 'required|string|max:255',
            'role_id' => 'required|integer|exists:roles,id',
            'numero'=>'required|numeric',
        ]);
        // Trouver la catégorie par son ID

        $user = User::findOrFail($id);

        // Mise à jour des champs de la catégorie
        $user->nom = $request->input('nom');
        $user->prenom = $request->input('prenom');
        $user->email = $request->input('email');
        $user->adresse = $request->input('adresse');
        $user->role_id = $request->input('role_id');
        $user->numero = $request->input('numero');

        // Sauvegarder les changements
        $user->save();
        return redirect()->route('listUsers')->with('success', 'Utilisateur mis à jour avec succès!');

        }else{
           return redirect()->route('listUsers')->with('error', 'Vous n\'avez pas la permission de modifier un utilisateur.');

        }


}

    public function supprimerUtilisateur($id)
    {
        /** @var \App\Models\User $user */
                $user = auth()->user();
            // Vérification des permissions de l'utilisateur
        if ($user->hasPermission('supprission_des_utilisateurs')) {
                // Trouver l'utilisateur par son ID
                $user = User::find($id);
                // Vérifier si l'utilisateur existe
                if (!$user) {
                    return redirect()->route('listUsers')->with('error', 'Utilisateur non trouvé.');
                }
                // Supprimer l'utilisateur
                $user->delete();
                // Rediriger avec un message de succès
                return redirect()->route('listUsers')->with('success', 'Utilisateur supprimé avec succès.');
        }else{
            // Retourner une réponse d'erreur ou rediriger l'utilisateur
                return redirect()->route('listUsers')->with('error', 'Vous n\'avez pas la permission de supprimer un utilisateur.');
        }

    }


    public function resend(Request $request)
    {
        // Récupérer l'adresse e-mail depuis la session
        $email = Session::get('email');

        // Vérifier que l'adresse e-mail est définie dans la session
        if (!$email) {
            return view('auth.verification')->with('error', 'Aucun mail trouvé');
        }

        // Trouver l'utilisateur par e-mail
        $user = User::where('email', $email)->first();

        // Vérifier si l'utilisateur existe
        if (!$user) {
            return view('auth.verification')->with('error', 'Utilisateur non trouvé');
        }

        // Générer un nouveau code de vérification
        $verificationCode = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        // Mettre à jour le code de vérification pour l'utilisateur
        $user->verification_code = $verificationCode;
        $user->save();

        // Envoyer le code de vérification par e-mail
        Mail::to($email)->send(new VerificationCodeEmail($verificationCode));

        return redirect()->route('verification.form')->with('success', 'Un nouveau code a été envoyé à votre adresse e-mail.');
    }


    public function exportExcel()
    {
        return Excel::download(new UsersExport, 'users.xlsx');
    }
}
