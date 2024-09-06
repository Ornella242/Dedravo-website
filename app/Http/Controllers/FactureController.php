<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Facture;
use PDF;
use Dompdf\Dompdf;
use Dompdf\Options;
use Illuminate\Support\Facades\View;
use App\Mail\FacturePDFMail;
use App\Models\Commande;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;


class FactureController extends Controller
{
    public function index()
    {
         /** @var \App\Models\User $user */
         $user = auth()->user();
            // Vérification des permissions de l'utilisateur
        if ($user->hasPermission('lecture_des_factures')) {
            $factures = Facture::all();
            return view('dashboard.factures', compact('factures'));
        }else{
            return redirect()->route('accueilMembre')->with('error', 'Vous n\'avez pas la permission de voir la liste des factures.');

        }

    }

    public function indexClient()
    {
        $user = Auth::user();

        // Récupérer les factures du client connecté
        $factures = $user->facture;

        return view('dashboard.facturesClient', compact('factures'));
    }

    public function filtre(Request $request)
    {
         /** @var \App\Models\User $user */
         $user = auth()->user();
            // Vérification des permissions de l'utilisateur
        if ($user->hasPermission('filtre_des_factures')) {

            $selectedMonth = $request->input('month');
            // Filtrer les factures en fonction du mois sélectionné
            $factures = Facture::whereHas('commande', function ($query) use ($selectedMonth) {
                $query->whereYear('dateCommande', '=', date('Y', strtotime($selectedMonth)))
                      ->whereMonth('dateCommande', '=', date('m', strtotime($selectedMonth)));
            })->get();

            if ($selectedMonth) {
                $carbonDate = Carbon::parse($selectedMonth);
                $moisAnneeSelectionnes = $carbonDate->locale('fr')->isoFormat('MMMM YYYY');
            } else {
                $moisAnneeSelectionnes = null;
            }
            // Passer les données à la vue
            return view('dashboard.factures', compact('factures', 'moisAnneeSelectionnes'));
        }else{
            return redirect()->route('listFactures')->with('error', 'Vous n\'avez pas la permission de filtrer la liste des factures.');

        }
    }

    public function enregistrerTypeReglement(Request $request)
    {
        $request->validate([
            'facture_id' => 'required|integer|exists:factures,id',
            'type_reglement' => 'required|string|in:Mobile Money,Virement Bancaire,Paiement Cash',
        ]);

        // Mettre à jour le type de règlement dans la base de données
        $facture_id = $request->input('facture_id');
        $nouveauTypeReglement = $request->input('type_reglement');

        $facture = Facture::findOrFail($facture_id);
        if ($facture) {
            $facture->type_reglement = $nouveauTypeReglement;
            $facture->save();
        }

        // Redirection avec un message de succès
        return redirect()->back()->with('success', 'Type de règlement ajouté avec succès.');
    }


    public function appercu($id)
    {
        /** @var \App\Models\User $user */
            $user = auth()->user();
            // Vérification des permissions de l'utilisateur
        if ($user->hasPermission('lecture_détails_factures')) {
            // Charger la facture avec ses relations
            $facture = Facture::with(['user','commande', 'produit'])->findOrFail($id);
            // dd($facture->commande);
            $commissionLivraison = $facture->commande->commissionLivraison;
            $commissionCommande = $facture->commande->commissionCommande;
            //  dd($commission);

            $typeUser = $facture->user->typeUser;

            return view('dashboard.apercufacture', [
                'type' => "commande",
                'facture' => $facture,
                'user' => $facture->user,
                'commande' => $facture->commande,
                'produits' => $facture->produit,
                'typeUser' => $typeUser,
                'commissionLivraison'=> $commissionLivraison,
                'commissionCommande'=> $commissionCommande
            ]);
        }else{
            return redirect()->route('listFactures')->with('error', 'Vous n\'avez pas la permission de voir les détails d\'une facture');

        }
    }


    public function appercuExpedition($id)
    {
        /** @var \App\Models\User $user */
            $user = auth()->user();
            // Vérification des permissions de l'utilisateur
        if ($user->hasPermission('lecture_détails_factures')) {
            // Charger la facture avec ses relations
            $facture = Facture::with(['user','expedition'])->findOrFail($id);
            $montantExpedition = $facture->expedition->montantExpedition;

            $typeUser = $facture->user->typeUser;

            return view('dashboard.apercufacture', [
                'type' => "expedition",
                'facture' => $facture,
                'user' => $facture->user,
                'expedition' => $facture->expedition,
                'typeUser' => $typeUser,
                'montantExpedition'=> $montantExpedition,
            ]);
        }else{
            return redirect()->route('listFactures')->with('error', 'Vous n\'avez pas la permission de voir les détails d\'une facture');

        }
    }

    public function generateAndEmailPDF(Request $request, $id)
    {
        // Récupérer la facture
        $facture = Facture::findOrFail($id);
        $user = $facture->user;
        $commande = $facture->commande;

        // Rendre la vue facture et obtenir le HTML
        $html = view('dashboard.facture', compact('facture', 'user','commande'))->render();

        // Initialiser DomPDF
        $options = new Options();
        $options->set('isHtml5ParserEnabled', true);
        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        // Nommer et sauvegarder le fichier PDF sur le serveur
        $pdfFileName = 'Facture ' . $user->nom . ' '. $user->prenom . '.pdf';
        $pdfFilePath = storage_path('app/pdf/' . $pdfFileName); // Modifier le chemin selon votre structure

        file_put_contents($pdfFilePath, $dompdf->output());

        // Appeler la fonction pour envoyer l'e-mail avec le fichier PDF en pièce jointe
        $this->sendPDFByEmail($facture, $pdfFilePath);
    }

    private function sendPDFByEmail($facture, $pdfFilePath)
    {
        Mail::to($facture->user->email)->send(new FacturePDFMail($facture, $pdfFilePath));
        // Vous pouvez supprimer le fichier PDF après l'envoi de l'e-mail si nécessaire
        unlink($pdfFilePath); // Assurez-vous d'avoir les permissions nécessaires
    }


    public function downloadPDF(Request $request, $id)
    {
        // Générer et envoyer le PDF par e-mail
        $this->generateAndEmailPDF($request, $id);

        // Rediriger ou afficher un message de confirmation
        return redirect()->back()->with('success', 'Facture envoyée par e-mail.');
    }


    public function downloadFactureCommande(Request $request, $id)
    {
        // Récupérer la facture
        $facture = Facture::findOrFail($id);
        $user = $facture->user;
        $commande = $facture->commande;
        $type = "commande";

        // Rendre la vue facture et obtenir le HTML
        $html = view('dashboard.facture', compact('facture', 'user','commande', 'type'))->render();

        // Initialiser DomPDF
        $options = new Options();
        $options->set('isHtml5ParserEnabled', true);
        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        // Télécharger le fichier PDF
        return $dompdf->stream('Facture ' . $user->nom . ' '. $user->prenom . '.pdf');
    }


    public function downloadFactureExpedition(Request $request, $id)
    {
        // Récupérer la facture
        $facture = Facture::findOrFail($id);
        $user = $facture->user;
        $expedition = $facture->expedition;
        $type = "expedition";
        
        // Rendre la vue facture et obtenir le HTML
        $html = view('dashboard.facture', compact('facture', 'user','expedition', 'type'))->render();

        // Initialiser DomPDF
        $options = new Options();
        $options->set('isHtml5ParserEnabled', true);
        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        // Télécharger le fichier PDF
        return $dompdf->stream('Facture ' . $user->nom . ' '. $user->prenom . '.pdf');
    }


}
