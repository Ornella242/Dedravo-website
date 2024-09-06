<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\LoginRequest;
use App\Models\User;
use App\Models\Country;
use App\Models\TypeCategory;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use App\Services\EmailService;
use Illuminate\Support\Facades\Hash;
Use Illuminate\Support\Str;
Use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Password;
use App\Notifications\VerifyEmail;

class AuthController extends Controller
{
    public function login()
    {
        return view('auth.login');
    }

    public function logout()
    {
        Auth::logout();
        return to_route('auth.login');
    }


    public function doLogin(LoginRequest $request)
    {
        // Valider les données du formulaire
        $credentials = $request->validated();

        // Tentative d'authentification de l'utilisateur
        if (Auth::attempt($credentials)) {
            // Authentification réussie
            $user = Auth::user();

            if ($user->role->name === 'Client') {
                return redirect()->route('accueil');
            } elseif ($user->role->name === 'Administrateur') {
                return redirect()->route('accueilAdmin');
            } else {
                // Par défaut, rediriger vers une route générique
                return redirect()->route('accueilMembre');
            }
        } else {
            // Authentification échouée, rediriger avec un message d'erreur
            return redirect()->route('auth.login')->withErrors([
                'email' => 'Email ou mot de passe invalide.'
            ])->withInput($request->only('email'));
        }
    }

    public function forgotPassword(){
        return view("auth.forgot_password");
    }


     public function forgotPasswordPost(Request $request){
         $request->validate([
             'email' => 'required|email|exists:users',
            ]);

        $token = Str::random(64);

        DB::table('password_reset_tokens')->insert([
            'email' => $request->email,
            'token' => $token,
            'created_at' => Carbon::now()
        ]);
       // dd($request);
        Mail::send("emails.forgotPassword", ['token' => $token], function($message) use ($request){
            $message->to($request->email);
            $message->subject("Réinitialisation du mot de passe");
        });

        return redirect()->to(route('app_forgotpasswordPost'))->with("success", "Nous venons d'envoyer un message dans votre boîte mail");

     }

     public function showVerificationForm(){
        return view ('auth.verification');
     }

     public function verifyCode(Request $request)
    {
        /** @var \App\Models\User $user */
        $request->validate([
            'digit1' => 'required|digits:1',
            'digit2' => 'required|digits:1',
            'digit3' => 'required|digits:1',
            'digit4' => 'required|digits:1',
            'digit5' => 'required|digits:1',
            'digit6' => 'required|digits:1',
        ]);

          // Concaténer les chiffres pour former le code de vérification complet
        $verificationCode = $request->digit1 . $request->digit2 . $request->digit3 . $request->digit4 . $request->digit5 . $request->digit6;


        $user = User::where('verification_code', $verificationCode)
                    ->first();

        if (!$user) {
            return back()->withErrors(['verification_code' => 'Code de vérification invalide.']);
        }

        // Effacer le code de vérification après validation
        $user->update([
            'email_verified_at' => now(),
            'is_verified' => true,
            'verification_code' => null,
        ]);
        $user->save();

        // Rediriger vers la page de connexion avec un message de succès
        return redirect()->route('auth.login')->with('success', 'Inscription vérifiée avec succès. Vous pouvez maintenant vous connecter.');
    }


    public function resetPassword($token){
        return view('auth.resetPassword', compact('token'));
     }

     public function resetpasswordPost(Request $request){

        $request->validate([
            "email" => "required|email|exists:users",
            "password"=> [
                "required",
                "string",
                "min:8",
                "confirmed",
                "regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[$@$!%*?&]?)[A-Za-z\d$@$!%*?&]{8,}$/",
                // "regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).{8,}$/", // Au moins une minuscule, une majuscule et un chiffre, 8 caractères minimum
            ],
            "password_confirmation" => "required"
        ]);

        $updatePassword = DB::table('password_reset_tokens')
                ->where([
                    "email" =>$request->email,
                    "token" =>$request->token
                ])->first();

        if(!$updatePassword){
            return redirect()->to(route('app_resetpassword'))->with("error", "Invalide");
        }

        User::where("email", $request->email)
            ->update(['password'=>Hash::make($request->password)]);

        DB::table("password_reset_tokens")->where(["email" => $request->email])->delete();

        return redirect()->to(route("auth.login"))->with("success", "Réinitialisation réussie du mot de passe");
    }

}
