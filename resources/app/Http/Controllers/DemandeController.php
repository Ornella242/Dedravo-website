<?php

namespace App\Http\Controllers;

use App\Models\TypeCategory;
use App\Models\Service;
use App\Models\Category;
use App\Models\Piece;
use App\Models\User;
use App\Models\Demande;
use App\Models\ServicePiece;
use App\Models\DemandePiece;
use App\Models\DemandeTerminer;
use App\Notifications\NouvelleDemande;
use App\Notifications\StatutDemande;
use App\Notifications\DemandeTerminée;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

use Illuminate\Http\Request;

class DemandeController extends Controller
{
    public function servicesClient()
    {
        $type_category_id = TypeCategory::where('nameTypeCategory', 'Démarches administratives')->value('id');
        $listes = Category::where('type_category_id', $type_category_id)->get();
        $servicesClient = [];

        foreach ($listes as $liste) {
            $category_id = $liste->id;
            $services = Service::where('category_id', $category_id)->get();
            $servicesData = [];

            foreach ($services as $service) {
                $service_id = $service->id;
                $pieces = DB::table('service_piece')
                    ->join('piece', 'service_piece.piece_id', '=', 'piece.id')
                    ->select('piece.*')
                    ->where('service_piece.service_id', $service_id)
                    ->get();

                $servicesData[] = [
                    'service_id' => $service_id,
                    'nameService' => $service->nameService,
                    'description' => $service->description,
                    'image' => $service->image,
                    'duration' => $service->duration,
                    'pieces' => $pieces
                ];
            }

            $servicesClient[] = [
                'category_id' => $category_id,
                'nameCategory' => $liste->nameCategory,
                'image' => $liste->image,
                'services' => $servicesData
            ];
        }

        return view('client.pages.liste-services', compact('servicesClient'));
    }



    public function nouvelleDemande($id) {
        $serviceInfo = Service::where('id', $id)->first();

        $pieces = DB::table('service_piece')
            ->join('piece', 'service_piece.piece_id', '=', 'piece.id')
            ->select('piece.*')
            ->where('service_piece.service_id', $id)
            ->get();

        return view('client.pages.nouvelle-demande', compact('serviceInfo', 'pieces'));
    }

    public function showFormulaireDemande($client, $service) {
        $serviceInfo = Service::where('id', $service)->first();

        $pieces = DB::table('service_piece')
            ->join('piece', 'service_piece.piece_id', '=', 'piece.id')
            ->select('piece.*')
            ->where('service_piece.service_id', $service)
            ->get();

        $clientSelected = $client;
        $services = Service::get();
        $clients = User::where('role_id', 2)->get();

        return view('client.pages.add-demande', compact('services', 'clients', 'serviceInfo', 'pieces', "clientSelected"));
    }


    public function getFormulaireDeChoixClient() {
        $services = Service::get();
        $clients = User::where('role_id', 2)->get();
        return view('client.pages.add-demande', compact('services', 'clients'));
    }


    public function storeDemande(Request $request){

        $client_id = $request->input('client_id');
        if(isset($client_id)) {
            $client_id = $client_id;
        } else {
            $client_id = Auth::user()->id;
        }
        
        $servicePiece = ServicePiece::where('service_id', $request->service_id)->get();
        $errorMessages = [];
        $data = [];

        foreach ($servicePiece as $piece) {

            $pieceInfo = Piece::where('id', $piece->piece_id)->first();

            // Faire les verifications selon le type de fichier
            if ($pieceInfo->type === 'file') {

                if (empty($_FILES[$piece->piece_id])) {
                    $errorMessages[] = 'Le champ ' . $pieceInfo->namePiece . ' est requis.';
                } elseif ($_FILES[$piece->piece_id]['error'] !== UPLOAD_ERR_OK) {
                    $errorMessages[] = 'Le champ ' . $pieceInfo->namePiece . ' doit être un fichier.';
                } else {
                    $file = $request->file($piece->piece_id);
                    $timestamp = time();
                    $extension = $file->getClientOriginalExtension();
                    $filename = $timestamp.$piece->piece_id. '.' . $extension;
                    $file->storeAs('public/demandes', $filename);
                    $valeur_piece = $filename;

                    $array = [
                        "piece_id" => $piece->piece_id,
                        "valeur_piece" => $valeur_piece
                    ];

                    $data[] = $array;
                }

            } else {
                if ($pieceInfo->type == "email") {
                    if (!isset($_POST[$piece->piece_id]) || empty($_POST[$piece->piece_id])) {
                        $errorMessages[] = 'Le champ ' . $pieceInfo->namePiece . ' est requis.';
                    } elseif (!filter_var($_POST[$piece->piece_id], FILTER_VALIDATE_EMAIL)) {
                        $errorMessages[] = 'Le champ ' . $pieceInfo->namePiece . ' doit être une adresse e-mail valide.';
                    } else {
                        $valeur_piece = $_POST[$piece->piece_id];
                        $array = [
                            "piece_id" => $piece->piece_id,
                            "valeur_piece" => $valeur_piece
                        ];

                        $data[] = $array;
                    }
                } elseif ($pieceInfo->type == "text") {
                    if (!isset($_POST[$piece->piece_id]) || empty($_POST[$piece->piece_id])) {
                        $errorMessages[] = 'Le champ ' . $pieceInfo->namePiece . ' est requis.';
                    } elseif (!is_string($_POST[$piece->piece_id])) {
                        $errorMessages[] = 'Le champ ' . $pieceInfo->namePiece . ' doit être une chaîne de caractères.';
                    } else {
                        $valeur_piece = $_POST[$piece->piece_id];
                        $array = [
                            "piece_id" => $piece->piece_id,
                            "valeur_piece" => $valeur_piece
                        ];

                        $data[] = $array;
                    }
                } elseif ($pieceInfo->type == "number") {
                    if (!isset($_POST[$piece->piece_id]) || empty($_POST[$piece->piece_id])) {
                        $errorMessages[] = 'Le champ ' . $pieceInfo->namePiece . ' est requis.';
                    } elseif (!is_numeric($_POST[$piece->piece_id])) {
                        $errorMessages[] = 'Le champ ' . $pieceInfo->namePiece . ' doit être un nombre.';
                    } else {
                        $valeur_piece = $_POST[$piece->piece_id];
                        $array = [
                            "piece_id" => $piece->piece_id,
                            "valeur_piece" => $valeur_piece
                        ];

                        $data[] = $array;
                    }
                } elseif ($pieceInfo->type == "select") {
                    if (!isset($_POST[$piece->piece_id]) || empty($_POST[$piece->piece_id])) {
                        $errorMessages[] = 'Le champ ' . $pieceInfo->namePiece . ' est requis.';
                    } else {
                        $valeur_piece = $_POST[$piece->piece_id];
                        $array = [
                            "piece_id" => $piece->piece_id,
                            "valeur_piece" => $valeur_piece
                        ];

                        $data[] = $array;
                    }
                } elseif ($pieceInfo->type == "date") {
                    if (!isset($_POST[$piece->piece_id]) || empty($_POST[$piece->piece_id])) {
                        $errorMessages[] = 'Le champ ' . $pieceInfo->namePiece . ' est requis.';
                    } else {
                        // Validation de la date
                        $date = $_POST[$piece->piece_id];
                        $dateParts = explode('-', $date); // Supposant que la date est au format YYYY-MM-DD

                        if (count($dateParts) !== 3 || !checkdate($dateParts[1], $dateParts[2], $dateParts[0])) {
                            $errorMessages[] = 'Le champ ' . $pieceInfo->namePiece . ' doit être une date valide.';
                        } else {
                            // Traitement supplémentaire de la date si nécessaire
                            $valeur_piece = $date;

                            $array = [
                                "piece_id" => $piece->piece_id,
                                "valeur_piece" => $valeur_piece
                            ];

                            $data[] = $array;
                        }
                    }
                }
            }

        }

        if(sizeof($errorMessages) > 0) {
            // return back()->with('success', 'Votre demande a été enregistrée.');
            return back()->with('errorMessages', $errorMessages);
        } else {

            // dd($data);

            $demande = new Demande();
            $demande->user_id = $client_id;
            $demande->service_id = $request->service_id;
            $demande->statut = "En attente";
            $demande->save();


            foreach ($data as $value) {
                $demandePiece = new DemandePiece();
                $demandePiece->demande_id = $demande->id;
                $demandePiece->piece_id = $value['piece_id'];
                $demandePiece->valeur_piece = $value['valeur_piece'];
                $demandePiece->save();
            }

                 /** @var \App\Models\User $user **/
                 $admin = User::where('role_id', 1)->first();
                 $admin->notify(new NouvelleDemande($demande));
            return back()->with('success', 'Votre demande a été enregistrée.');

        }

    }


    public function listeDemandes(){
        $demandes = Demande::where('user_id', Auth::user()->id)
            ->join('service', 'demande.service_id', '=', 'service.id')
            ->select('demande.*', 'service.nameService')
            ->get();
        return view('client.pages.liste-demandes', compact('demandes'));
    }

    // Liste des demandes en attentes (Admin)
    public function demandesEnAttentes(){
        $demandes = Demande::where('statut', 'En attente')
            ->join('service', 'demande.service_id', '=', 'service.id')
            ->join('users', 'demande.user_id', '=', 'users.id')
            ->select('demande.*', 'service.nameService', 'users.firstname', 'users.lastname', 'users.email')
            ->orderBy('demande.id', 'desc')
            ->get();

        return view('client.pages.demandes-en-attentes', compact('demandes'));
    }

    // Liste des demandes en cours (Admin)
    public function demandesEnCours(){
        $demandes = Demande::where('statut', 'En cours')
            ->join('service', 'demande.service_id', '=', 'service.id')
            ->join('users', 'demande.user_id', '=', 'users.id')
            ->select('demande.*', 'service.nameService', 'users.firstname', 'users.lastname', 'users.email')
            ->orderBy('demande.id', 'desc')
            ->get();
        return view('client.pages.demandes-en-cours', compact('demandes'));
    }

    // Liste des demandes terminées (Admin)
    public function demandesTerminees(){
        $demandes = Demande::where('statut', 'Terminée')
            ->join('service', 'demande.service_id', '=', 'service.id')
            ->join('users', 'demande.user_id', '=', 'users.id')
            ->select('demande.*', 'service.nameService', 'users.firstname', 'users.lastname', 'users.email')
            ->orderBy('demande.id', 'desc')
            ->get();
        return view('client.pages.demandes-terminees', compact('demandes'));
    }


    public function detailsDemande($id) {
        if(isEncrypted($id)) {
            $id = decrypt_id($id);
        }
        $demande = Demande::where('id', $id)->first();
        $user_id = $demande->user_id;
        $service_id = $demande->service_id;
        $date_cloture = $demande->date_cloture;
        $statut = $demande->statut;
        $commentaire = $demande->commentaire;
        $created_at = $demande->created_at;
        $updated_at = $demande->updated_at;

        if(Auth::user()->id == $user_id) {
            $serviceInfo = Service::where('id', $service_id)->first();
            $pieces = DB::table('service_piece')
            ->join('piece', 'service_piece.piece_id', '=', 'piece.id')
            ->where('service_piece.service_id', $service_id)
            ->select('piece.namePiece', 'piece.id', 'piece.type', 'piece.restriction')
            ->get();

            $demandePiece = DemandePiece::where('demande_id', $id)
                ->join('piece', 'demande_piece.piece_id', '=', 'piece.id')
                ->get();

            $demandeTerminer = DemandeTerminer::where('demande_id', $id)
                ->join('piece', 'demande_terminer.piece_id', '=', 'piece.id')
                ->get();

            return view('client.pages.details-demande', compact('demande', 'serviceInfo', 'pieces', 'demandePiece', 'demandeTerminer'));
        } else {
            return redirect()->back()->with('error', 'La demande spécifiée n\'existe pas.');
        }

    }


    public function gestionDemande($id) {
        $demande = Demande::where('id', $id)->first();
        $user_id = $demande->user_id;
        $service_id = $demande->service_id;
        $date_cloture = $demande->date_cloture;
        $statut = $demande->statut;
        $commentaire = $demande->commentaire;
        $created_at = $demande->created_at;
        $updated_at = $demande->updated_at;

        $listePieces = Piece::get();
        $serviceInfo = Service::where('id', $service_id)->first();
        $pieces = DB::table('service_piece')
        ->join('piece', 'service_piece.piece_id', '=', 'piece.id')
        ->where('service_piece.service_id', $service_id)
        ->select('piece.namePiece', 'piece.id', 'piece.type', 'piece.restriction')
        ->get();

        $demandePiece = DemandePiece::where('demande_id', $id)
        ->join('piece', 'demande_piece.piece_id', '=', 'piece.id')
        ->get();

        $user = User::find($user_id);

        return view('client.pages.gestion-demande', compact('demande', 'serviceInfo', 'pieces', 'demandePiece', 'listePieces', 'user'));
    }


    public function enregistrerMontantDemande(Request $request, $id) {
        $demande = Demande::find($id);

        if ($demande) {
            $demande->montant = $request->montant;
            $demande->save();

            return redirect()->back()->with('success', 'Le statut de la demande a été mis à jour avec succès.');
        } else {
            return redirect()->back()->with('error', 'La demande spécifiée n\'existe pas.');
        }
    }


    public function changerStatut($id) {
        $demande = Demande::find($id);

        if ($demande) {
            $demande->statut = 'En cours';
            $demande->save();
            $demande->user->notify(new StatutDemande($demande));
            return redirect()->back()->with('success', 'Le statut de la demande a été mis à jour avec succès.');
        } else {
            return redirect()->back()->with('error', 'La demande spécifiée n\'existe pas.');
        }
    }



    public function ajoutPiece(Request $request) {
        // Récupérer l'ID de la pièce sélectionnée depuis la requête
        $pieceId = $request->input('piece_id');
        $piece = Piece::find($pieceId);

        if ($piece) {
            // Initialiser une chaîne pour stocker le format HTML
            $html = '<div>';

            // Vérifier le type de pièce
            switch ($piece->type) {
                case 'text':
                    // Formater les données pour le type "text"
                    $html .= '<input class="form-control" type="text" id="piece'.$pieceId.'" name="piece'.$pieceId.'">';
                    $html .= '<input class="form-control namePiece'.$pieceId.'" type="hidden" value="'.$piece->namePiece.'" id="" name="">';
                    $html .= '<input class="form-control typePiece'.$pieceId.'" type="hidden" value="'.$piece->type.'" id="" name="">';
                    break;
                case 'file':
                    // Formater les données pour le type "file"
                    $html .= '<input class="form-control" type="file" id="piece'.$pieceId.'" name="piece'.$pieceId.'">';
                    $html .= '<input class="form-control namePiece'.$pieceId.'" type="hidden" value="'.$piece->namePiece.'" id="" name="">';
                    $html .= '<input class="form-control typePiece'.$pieceId.'" type="hidden" value="'.$piece->type.'" id="" name="">';
                    break;
                case 'number':
                    // Formater les données pour le type "number"
                    $html .= '<input class="form-control" type="number" id="piece'.$pieceId.'" name="piece'.$pieceId.'">';
                    $html .= '<input class="form-control namePiece'.$pieceId.'" type="hidden" value="'.$piece->namePiece.'" id="" name="">';
                    $html .= '<input class="form-control typePiece'.$pieceId.'" type="hidden" value="'.$piece->type.'" id="" name="">';
                    break;
                default:
                    echo 'Type de pièce inconnu.';
                    return;
            }

            // Fermer la balise div
            $html .= '</div>';

            echo $html;
        } else {
            echo 'Pièce non trouvée.';
        }
    }




    public function terminerDemande(Request $request) {
        try {
            // Récupérer l'ID de la demande
            $demande_id = $request->demande_id;
            // Trouver la demande correspondante
            $demande = Demande::findOrFail($demande_id);

            // Si la demande existe
            if ($demande) {
                foreach ($request->pieces as $piece) {
                    // Vérifier si la pièce existe
                    $pieceInfo = Piece::findOrFail($piece);
                    $inputPiece = 'piece' . $piece;
                    // Valider les pièces en fonction de leur type

                    if ($pieceInfo->type === 'file') {
                        // $request->validate([
                        //     $inputPiece => [
                        //         'required' => 'Le champ '.$pieceInfo->nom.' est obligatoire.',
                        //         'file' => 'Le champ '.$pieceInfo->nom.' doit être un fichier.',
                        //     ],
                        // ]);

                        // Stocker le fichier
                        $file = $request->file($inputPiece);
                        $timestamp = time();
                        $extension = $file->getClientOriginalExtension();
                        $filename = $timestamp . '.' . $extension;
                        $file->storeAs('public/demandes', $filename);

                        $valeur_piece = $filename;
                    } else {
                        // $request->validate([
                        //     $inputPiece => [
                        //         'required' => 'Le champ '.$pieceInfo->nom.' est obligatoire.',
                        //     ],
                        // ]);

                        $valeur_piece = $request->input($inputPiece);
                    }

                    // Enregistrer la pièce de la demande
                    $demandePiece = new DemandeTerminer();
                    $demandePiece->demande_id = $demande_id;
                    $demandePiece->piece_id = $piece;
                    $demandePiece->valeur_piece = $valeur_piece;
                    $demandePiece->save();
                }

                // $demande->user->notify(new StatutDemandeChange($demande));

                // Mettre à jour le statut de la demande
                $demande->statut = 'Terminée';
                $demande->save();
                $demande->user->notify(new StatutDemande($demande));
                // Retourner avec un message de succès
                return back()->with('success', 'Votre demande a été enregistrée.');
            } else {
                // Si la demande n'existe pas, retourner une erreur
                return back()->with('error', 'La demande spécifiée n\'existe pas.');
            }
        } catch (\Exception $e) {
            // Retourner une erreur en cas d'exception
            return back()->with('error', 'Une erreur est survenue : ' . $e->getMessage());
        }
    }


    
    public function supprimerDemande($id) {
        if(isset($id)) {
            $demande = Demande::where('id', $id)->first();
            if($demande) {
                if($demande->user_id == Auth::user()->id) {
                    if($demande->statut == "En attente") {
                        $demande->delete(); 
                        return redirect()->back()->with('success', 'Demande supprimée.');
                    } else {
                        return redirect()->back()->with('error', 'Vous ne pouvez pas effectuer cette opération.');
                    }
                } else {
                    return redirect()->back()->with('error', 'Vous n\'êtes pas autorisé à effectuer cette opération.');
                }
            } else {
                return redirect()->back()->with('error', 'La demande que vous essayez de supprimer n\'existe pas.');
            }
        } else {
            return redirect()->back()->with('error', 'ID de demande invalide.');
        }
    }
    



}
