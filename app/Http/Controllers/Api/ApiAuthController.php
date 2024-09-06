<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Mail;

class ApiAuthController extends Controller
{
     /**
     * Login
     * @param Request $request
     * @return User
     */
    public function login(Request $request)
    {
        // Valider les données du formulaire
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string|min:6',
        ]);

        // Tentative d'authentification de l'utilisateur
        if (Auth::attempt($credentials)) {
            // Authentification réussie
            $user = Auth::user();
            return response()->json([
                'message' => 'Connexion réussie',
                'user' => $user,
                'status' => 1,
                'token' => $user->createToken('authToken')->plainTextToken
            ], 200);
        } else {
            // Authentification échouée
            return response()->json([
                'message' => 'Email ou mot de passe invalide',
                'status' => 0,
            ], 401);
        }
    }

    public function logout(Request $request)
    {
        $request->user()->tokens()->delete();
        return response()->json([
            'message' => 'Déconnexion réussie',
            'status' => 1,
        ], 200);
    }

    public function forgotPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
        ]);

        $token = Str::random(64);

        DB::table('password_reset_tokens')->insert([
            'email' => $request->email,
            'token' => $token,
            'created_at' => Carbon::now()
        ]);

        Mail::send("emails.forgotPassword", ['token' => $token], function ($message) use ($request) {
            $message->to($request->email);
            $message->subject("Réinitialisation du mot de passe");
        });

        return response()->json([
            'message' => "Nous venons d'envoyer un message dans votre boîte mail"
        ], 200);
    }

    public function verifyCode(Request $request)
    {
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

        $user = User::where('verification_code', $verificationCode)->first();

        if (!$user) {
            return response()->json([
                'message' => 'Code de vérification invalide'
            ], 400);
        }

        // Effacer le code de vérification après validation
        $user->update([
            'email_verified_at' => now(),
            'is_verified' => true,
            'verification_code' => null,
        ]);

        $user->save();

        return response()->json([
            'message' => 'Inscription vérifiée avec succès. Vous pouvez maintenant vous connecter.'
        ], 200);
    }

    public function resetPassword(Request $request, $token)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
                'regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[$@$!%*?&]?)[A-Za-z\d$@$!%*?&]{8,}$/',
            ],
            'password_confirmation' => 'required'
        ]);

        $updatePassword = DB::table('password_reset_tokens')
            ->where([
                'email' => $request->email,
                'token' => $token
            ])->first();

        if (!$updatePassword) {
            return response()->json([
                'message' => 'Jeton de réinitialisation invalide'
            ], 400);
        }

        User::where('email', $request->email)
            ->update(['password' => Hash::make($request->password)]);

        DB::table('password_reset_tokens')->where(['email' => $request->email])->delete();

        return response()->json([
            'message' => 'Réinitialisation réussie du mot de passe'
        ], 200);
    }
}
