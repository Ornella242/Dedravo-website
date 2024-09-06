<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use App\Mail\PasswordEmail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use App\Exports\ClientsExport;
use App\Imports\ClientsImport;
use Maatwebsite\Excel\Facades\Excel;
use Dompdf\Dompdf;
use Dompdf\Options;
use Illuminate\Support\Facades\View;

use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\File;

class ClientController extends Controller
{

    public function clients()
    {
         /** @var \App\Models\User $user */
         $user = auth()->user();
         // Vérification des permissions de l'utilisateur
        if ($user->hasPermission('lecture_des_clients')) {
            $roleClientId = 2;
            $clients = User::where('role_id', $roleClientId)->get();
            $clientsParticuliers = User::where('typeUser', 'particulier')
            ->where('role_id', 2)
            ->count();
            $clientsEntreprises = User::where('typeUser','entreprise')->count();

            // return view('dashboard.clients')->with('clients', $clients);
            return view('dashboard.clients', [
                'clients' => $clients,
                'clientsParticuliers' => $clientsParticuliers,
                'clientsEntreprises' => $clientsEntreprises,
            ]);
        }else{
            // dd('hi');
            return redirect()->route('accueilMembre')->with('error', 'Vous n\'avez pas la permission de voir la liste des clients.');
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

    public function ajouterClient(Request $request) {
         /** @var \App\Models\User $user */
         $user = auth()->user();
            // Vérification des permissions de l'utilisateur
        if ($user->hasPermission('ajout_des_clients')) {
                // Génération d'un mot de passe aléatoire
            $randomPassword = $this->generatePassword();
            if($request->input('typeChoisi') == "particulier") {
                $validator = Validator::make($request->all(), [
                    'nomParticulier' => 'required|string|max:255',
                    'prenomParticulier' => 'required|string|max:255',
                    'emailParticulier' => 'required|email|unique:users,email',
                    'numeroParticulier' => 'required|numeric',
                    'adresseParticulier' => 'required|string|max:255',
                ]);

                if ($validator->fails()) {
                    return redirect()->back()->withErrors($validator)->withInput();
                }

                // Création d'un nouvel utilisateur
                $user = new User();
                $user->nom = $request->input('nomParticulier');
                $user->prenom = $request->input('prenomParticulier');
                $user->email = $request->input('emailParticulier');
                $user->role_id = 2;
                $user->numero = $request->input('numeroParticulier');
                $user->typeUser = "particulier";
                $user->adresse = $request->input('adresseParticulier');
                $user->password = Hash::make($randomPassword);

            } else {
                try {
                    $validator1 = Validator::make($request->all(), [
                        'nomEntreprise' => 'required|string|max:255',
                        'ifuEntreprise' => 'required|integer',
                        'emailEntreprise' => 'required|email|unique:users,email',
                        'numeroEntreprise' => 'required|numeric',
                        'adresseEntreprise' => 'required|string|max:255',
                    ]);
                } catch (\Throwable $th) {
                    dd($th);
                }

                if ($validator1->fails()) {
                    return redirect()->back()->withErrors($validator1)->withInput();
                }

                // Création d'un nouvel utilisateur
                $user = new User();
                $user->nom = $request->input('nomEntreprise');
                $user->ifu = $request->input('ifuEntreprise');
                $user->email = $request->input('emailEntreprise');
                $user->role_id = 2;
                $user->numero = $request->input('numeroEntreprise');
                $user->typeUser = "entreprise";
                $user->adresse = $request->input('adresseEntreprise');
                $user->password = Hash::make($randomPassword);
            }
            $user->save();
            try {
                Mail::to($user->email)->send(new PasswordEmail($user, $randomPassword));
                // Redirection avec un message de succès
                return redirect()->route('listClients')->with('success', 'Client créé avec succès! Le mot de passe a été envoyé par email.');
            } catch (\Exception $e) {
                // Gestion des exceptions et affichage d'un message d'erreur
                Log::error('Erreur lors de l\'envoi de l\'email : ' . $e->getMessage());
                return redirect()->route('listClients')->with('error', 'Client créé mais une erreur est survenue lors de l\'envoi de l\'email : ' . $e->getMessage());
            }
        }else{
            return redirect()->route('listClients')->with('error', 'Vous n\'avez pas la permission d\'ajouter un client.');
        }
    }


    public function modifierClient(Request $request, $id)
    {
        /** @var \App\Models\User $user */
        $user = auth()->user();
        // Vérification des permissions de l'utilisateur
        if ($user->hasPermission('modification_des_clients')) {
            // Validation des données en fonction du type d'utilisateur
            if($request->input('typeUser') == "entreprise") {
                // dd($id);
                try {
                    Validator::make($request->all(), [
                        'nom' => 'required|string|max:255',
                        'email' => 'required|email|max:255|unique:users,email,' . $id,
                        'numero' => 'required|string|max:15',
                        'adresse' => 'required|string|max:255',
                        'ifu' => 'required|string|size:13' . $id,
                    ]);

                } catch (\Throwable $th) {
                    dd($th->getMessage());
                }

            } else {
                Validator::make($request->all(), [
                    'nom' => 'required|string|max:255',
                    'prenom' => 'required|string|max:255',
                    'email' => 'required|email|max:255|unique:users,email,' . $id,
                    'numero' => 'required|string|max:15',
                    'adresse' => 'required|string|max:255',
                ]);
            }

            try {
                // Récupérer l'utilisateur existant
                $user = User::findOrFail($id);

                // Mettre à jour les attributs communs
                $user->nom = $request->input('nom');
                $user->email = $request->input('email');
                $user->numero = $request->input('numero');
                $user->adresse = $request->input('adresse');

                // Mettre à jour les attributs spécifiques en fonction du type d'utilisateur
                if($request->input('typeUser') == 'entreprise') {
                    $user->ifu = $request->input('ifu');
                } else {
                    $user->prenom = $request->input('prenom');
                }

                // Mettre à jour le mot de passe si présent dans la requête
                if ($request->has('password')) {
                    $user->password = Hash::make($request->input('password'));
                }

                // Sauvegarder les modifications
                $user->save();

                // Redirection avec message de succès
                return redirect()->back()->with('success', 'Client modifié avec succès.');

            } catch (\Throwable $th) {
                // Gérer les erreurs
                // dd($th); // Utilisation temporaire pour le débogage
            }
        }else{
            return redirect()->route('listClients')->with('error', 'Vous n\'avez pas la permission de modifier un client.');

        }

    }


    public function exportExcel()
    {
         /** @var \App\Models\User $user */
         $user = auth()->user();
         // Vérification des permissions de l'utilisateur
      if ($user->hasPermission('exportation_excel_des_clients')) {
        return Excel::download(new ClientsExport, 'clients.xlsx');
      }else{
         return redirect()->route('listClients')->with('error', 'Vous n\'avez pas la permission d\'exporter la liste des clients.');

      }

    }

  public function exportPDF()
    {
         /** @var \App\Models\User $user */
         $user = auth()->user();
         // Vérification des permissions de l'utilisateur
      if ($user->hasPermission('exportation_des_clients')) {
         // Validation des données de la requête
         set_time_limit(1200); // Augmenter la limite de temps d'exécution si nécessaire
         $clients = User::where('role_id', 2)->orderBy('nom', 'asc')->get();;

         // Charge la vue des clients dans une variable HTML
         $html = View::make('exports.clients_pdf', compact('clients'))->render();

         // Configure les options de DomPDF
         $options = new Options();
         $options->set('isHtml5ParserEnabled', true); // Activer le parseur HTML5

         // Initialise DomPDF
         $dompdf = new Dompdf($options);

         // Charge le contenu HTML dans DomPDF
         $dompdf->loadHtml($html);

         // Définir la taille et l'orientation du papier (par exemple A4 en mode portrait)
         $dompdf->setPaper('A4', 'portrait');

         // Rend le PDF
         $dompdf->render();

         // Télécharge le PDF dans le navigateur
         return $dompdf->stream('clients.pdf');
      }else{
         return redirect()->route('listClients')->with('error', 'Vous n\'avez pas la permission d\'exporter la liste des clients.');

      }

    }


    public function import(Request $request)
    {
         /** @var \App\Models\User $user */
         $user = auth()->user();
         // Vérification des permissions de l'utilisateur
      if ($user->hasPermission('importation_des_clients')) {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls',
        ]);

        $file = $request->file('file');
        $array = Excel::toArray(new ClientsImport, $file);

        foreach ($array as $ligne) {
            // Ignorer la première ligne si elle contient les en-têtes
            if ($ligne === $array[0]) {
                continue;
            }

            $nom = $ligne[0];
            $prenom = $ligne[1];
            $email = $ligne[2];
            $numero = $ligne[3];
            $adresse = $ligne[4];

            // Vérifier si l'utilisateur existe déjà
            $existingUser = User::where('email', $email)->first();
            if ($existingUser) {
                continue; // Si l'utilisateur existe, ne rien faire
            }

            // Génération d'un mot de passe aléatoire
            $randomPassword = $this->generatePassword();

            // Création d'un nouvel utilisateur
            $user = new User();
            $user->nom = $nom;
            $user->prenom = $prenom;
            $user->email = $email;
            $user->role_id = 2; // role client
            $user->numero = $numero;
            $user->adresse = $adresse;
            $user->password = Hash::make($randomPassword);

            $user->save();

            try {
                Mail::to($user->email)->send(new PasswordEmail($user, $randomPassword));
            } catch (\Exception $e) {
                Log::error('Erreur lors de l\'envoi de l\'email : ' . $e->getMessage());
            }
        }

        return redirect()->route('listClients')->with('success', 'Clients créés avec succès! Les mots de passe ont été envoyés par email.');

    }else{
         return redirect()->route('listClients')->with('error', 'Vous n\'avez pas la permission d\'importer la liste des clients.');

      }

    }
}
