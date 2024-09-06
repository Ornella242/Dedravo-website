<?php

use App\Http\Controllers\FactureController;
use App\Models\User;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::middleware('auth')->group(function () {
    // Backend
    Route::get('/accueil', 'App\Http\Controllers\AccueilController@index')->name('accueil');
    Route::get('/accueil-admin', 'App\Http\Controllers\AccueilController@indexAdmin')->name('accueilAdmin');
    Route::get('/accueil-membre', 'App\Http\Controllers\AccueilController@indexMembre')->name('accueilMembre');

    // Produits
    Route::get('/produits', 'App\Http\Controllers\ProduitController@produits');

    // User
    Route::get('/utilisateurs', 'App\Http\Controllers\UserController@listUsers')->name('listUsers');
    Route::put('/utilisateurs/{id}', 'App\Http\Controllers\UserController@modifierUser')->name('modifierUser');
    Route::post('/ajouter-user', 'App\Http\Controllers\UserController@ajouterUser')->name('ajouterUser');
    Route::delete('/supprimer-utilisateur/{id}','App\Http\Controllers\UserController@supprimerUtilisateur')->name('supprimerUtilisateur');
    Route::put('/bloquer-utilisateur/{id}','App\Http\Controllers\UserController@bloquerUtilisateur')->name('bloquerUtilisateur');
    Route::put('/debloquer-utilisateur/{id}','App\Http\Controllers\UserController@debloquerUtilisateur')->name('debloquerUtilisateur');
    Route::get('/list-users/{id}', 'App\Http\Controllers\UserController@view')->name('viewUser');
    Route::get('/get-users-by-role','App\Http\Controllers\UserController@getUsersByRole')->name('getUsersByRole');
    Route::get('/verification/resend', 'App\Http\Controllers\UserController@resend')->name('verification.resend');

    // Role
    Route::get('/roles', 'App\Http\Controllers\RoleController@listroles')->name('listRoles');
    Route::put('/roles/{id}', 'App\Http\Controllers\RoleController@modifierRole')->name('modifierRole');
    Route::post('/ajouter-role', 'App\Http\Controllers\RoleController@ajouterRole')->name('ajouterRole');
    Route::delete('/supprimer-role/{id}','App\Http\Controllers\RoleController@supprimerRole')->name('supprimerRole');
    Route::get('/roles/{id}', 'App\Http\Controllers\RoleController@view')->name('viewRole');

    // Permission
    Route::get('/permissions', 'App\Http\Controllers\PermissionController@listPermissions')->name('listPermissions');
    Route::put('/permissions/{id}', 'App\Http\Controllers\PermissionController@modifierPermission')->name('modifierPermission');
    Route::post('/ajouter-permission', 'App\Http\Controllers\PermissionController@ajouterPermission')->name('ajouterPermission');
    Route::delete('/supprimer-permission/{id}','App\Http\Controllers\PermissionController@supprimerPermission')->name('supprimerPermission');

    // Clients
    Route::get('/clients', 'App\Http\Controllers\ClientController@clients')->name('listClients');
    Route::post('/ajouter-client', 'App\Http\Controllers\ClientController@ajouterClient');
    Route::put('/modifier-client/{id}', 'App\Http\Controllers\ClientController@modifierClient');
    Route::get('export/users', 'App\Http\Controllers\ClientController@exportExcel')->name('users.export');
    Route::get('/export-pdf', 'App\Http\Controllers\ClientController@exportPDF')->name('export-pdf');
    Route::post('/import', 'App\Http\Controllers\ClientController@import')->name('excel.import');

    // Produits
    Route::get('/produits', 'App\Http\Controllers\ProduitController@produits');


    // Commandes
    Route::get('/commandes', 'App\Http\Controllers\CommandeController@commandes')->name('commandes');
    Route::get('/commandes/en-attentes', 'App\Http\Controllers\CommandeController@commandesEnAttentes');
    Route::get('/commandes/en-expeditions', 'App\Http\Controllers\CommandeController@commandesEnExpeditions');
    Route::get('/commandes/receptionnees', 'App\Http\Controllers\CommandeController@commandesReceptionnees');
    Route::get('/commandes/livrees', 'App\Http\Controllers\CommandeController@commandesLivrees');
    Route::post('/ajouter-commande', 'App\Http\Controllers\CommandeController@ajouterCommande')->name('ajouter_commande');
    Route::get('/details-commande/{id}', 'App\Http\Controllers\CommandeController@detailsCommande')->name('detailsCommande');
    Route::get('/details-commande/view/{id}', 'App\Http\Controllers\CommandeController@preview')->name('commande.preview');
    Route::delete('/supprimer-commande/{id}', 'App\Http\Controllers\CommandeController@supprimerCommande');
    Route::post('/calcul-commission', 'App\Http\Controllers\CommandeController@calculCommission')->name('calcul-commission');
    Route::post('/modifier-montant-livraison', 'App\Http\Controllers\CommandeController@modifierMontantLivraison')->name('modifierMontantLivraison');
    Route::post('/ajouter-note-commande', 'App\Http\Controllers\CommandeController@ajouterNote')->name('ajoutNoteCommande');


    // Expeditions
    Route::get("/expeditions", 'App\Http\Controllers\ExpeditionController@expeditions')->name('expeditions');
    Route::get('/expeditions/en-attentes', 'App\Http\Controllers\ExpeditionController@expeditionsEnAttentes');
    Route::get('/expeditions/en-expeditions', 'App\Http\Controllers\ExpeditionController@expeditionsEnCours');
    Route::get('/expeditions/receptionnees', 'App\Http\Controllers\ExpeditionController@expeditionsArrivees');
    Route::get('/expeditions/livrees', 'App\Http\Controllers\ExpeditionController@expeditionsLivrees');
    Route::post('/ajouter-expedition', 'App\Http\Controllers\ExpeditionController@ajouterExpedition');
    Route::delete('/supprimer-expedition/{id}', 'App\Http\Controllers\ExpeditionController@supprimerExpedition');
    Route::get('/details-expedition/{id}', 'App\Http\Controllers\ExpeditionController@detailsExpedition');
    Route::get('/details-expedition/view/{id}', 'App\Http\Controllers\ExpeditionController@preview')->name('expedition.preview');
    Route::post('/ajouter-note-expedition', 'App\Http\Controllers\ExpeditionController@ajouterNote')->name('ajoutNoteExpedition');


    // Facture
    Route::get('/factures','App\Http\Controllers\FactureController@index')->name('listFactures');
    Route::get('/facturesClient','App\Http\Controllers\FactureController@indexClient');
    Route::post('/factures/filtre', 'App\Http\Controllers\FactureController@filtre')->name('factures.filtre');
    Route::post('/enregistrer-type-reglement', 'App\Http\Controllers\FactureController@enregistrerTypeReglement')->name('enregistrerTypeReglement');
    Route::get('/facture/{id}','App\Http\Controllers\FactureController@appercu')->name('facture.apercu');
    Route::get('/facture-expedition/{id}','App\Http\Controllers\FactureController@appercuExpedition')->name('facture-expedition.apercu');
    // Route::get('/generate-pdf/{id}','App\Http\Controllers\FactureController@generatePDF')->name('export-pdf');
    Route::get('/download-pdf/{id}', [FactureController::class, 'downloadPDF'])->name('download-pdf');
    Route::get('/facture/{id}/download-facture-commande', [FactureController::class, 'downloadFactureCommande'])->name('download-facture-commande');
    Route::get('/facture/{id}/download-facture-expedition', [FactureController::class, 'downloadFactureExpedition'])->name('download-facture-expedition');


    // Paiements
     Route::get('/taux','App\Http\Controllers\TauxController@index')->name('dashboard.taux');
     Route::post('/enregistrer', 'App\Http\Controllers\TauxController@enregistrer')->name('enregistrer');
     Route::put('/modifier/{id}','App\Http\Controllers\TauxController@modifier')->name('modifier');

    // Storage URL
    Route::get('/qrcode/{filename}', function ($filename) {
        return response()->file(storage_path('app/public/qrcode/' . $filename));
    });

    // Profil Client
    Route::get('/commandesClient','App\Http\Controllers\CommandesClientController@index')->name('commandesClient');
    Route::get('/ExpeditionsClient','App\Http\Controllers\ExpeditionsClientController@index')->name('expeditionsClient');
    Route::get('/paiement','App\Http\Controllers\PaiementController@index')->name('paiement');

    // Blogs admin
    Route::get('/blogs', 'App\Http\Controllers\BlogController@indexAdmin');
    Route::post('/ajouter-post', 'App\Http\Controllers\BlogController@store')->name('ajouter.post');
    Route::put('/blogs/{blog}', 'App\Http\Controllers\BlogController@update')->name('blogs.update');
    Route::delete('/blogs/{blog}', 'App\Http\Controllers\BlogController@destroy')->name('blogs.destroy');

    // Profil
    Route::get('/profil', 'App\Http\Controllers\ProfilController@profil');
    Route::put('/modifier-profil', 'App\Http\Controllers\ProfilController@modifierProfil');
    Route::put('/modifier-mdp', 'App\Http\Controllers\ProfilController@modifierMdp');

    // FAQ
    Route::get('/faqAdmin', 'App\Http\Controllers\FaqAdminController@Faq');
    Route::post('/ajouter-faq', 'App\Http\Controllers\FaqAdminController@store')->name('ajouter.faq');
    Route::get('/faqs/{category}','App\Http\Controllers\FaqAdminController@getFaqsByCategory');
    // Route::put('/blogs/{blog}', 'App\Http\Controllers\BlogController@update')->name('blogs.update');
    // Route::delete('/blogs/{blog}', 'App\Http\Controllers\BlogController@destroy')->name('blogs.destroy');

});

// Inscription et authentification

Route::get('/connexion', 'App\Http\Controllers\AuthController@login')->name('auth.login');
Route::delete('/logout', 'App\Http\Controllers\AuthController@logout')->name('auth.logout');
Route::post('/connexion', 'App\Http\Controllers\AuthController@doLogin')->name('auth.dologin');

Route::get('/inscription', 'App\Http\Controllers\UserController@showRegistrationForm');
Route::post('/inscription', 'App\Http\Controllers\UserController@register')->name('auth.register');
Route::get('/forgot-password', 'App\Http\Controllers\AuthController@forgotPassword')->name('app_forgotpassword');
Route::post('/forgot-password', 'App\Http\Controllers\AuthController@forgotPasswordPost')->name('app_forgotpasswordPost');
Route::get('/verification','App\Http\Controllers\AuthController@showVerificationForm')->name('verification.form');
Route::post('/verification','App\Http\Controllers\AuthController@verifyCode')->name('verification.verify');
Route::get('/resend-code/{id}', 'App\Http\Controllers\UserController@resendCode')->name('resend.code');
Route::get('/reset_password/{token}', 'App\Http\Controllers\AuthController@resetPassword')->name('reset.password');
Route::post('/reset_password', 'App\Http\Controllers\AuthController@resetPasswordPost')->name('reset.password.post');

// Colis
Route::get('/', 'App\Http\Controllers\AccueilFrontController@index');
Route::get('/suivi-colis', 'App\Http\Controllers\AccueilFrontController@showForm')->name('suivi-colis.form');
Route::post('/suivi-colis', 'App\Http\Controllers\AccueilFrontController@suivreColis')->name('suivi-colis.submit');
Route::post('/suivi-colisexp', 'App\Http\Controllers\AccueilFrontController@suivreColisExp')->name('suivi-colisexp.submit');

// Tarifs
Route::get('/tarifspariscotonou', 'App\Http\Controllers\TarifsController@parisBenin');
Route::get('/tarifscotonouparis', 'App\Http\Controllers\TarifsController@beninParis');

// Contact
Route::get('/contact', 'App\Http\Controllers\ContactController@index');
Route::post('/contact', 'App\Http\Controllers\ContactController@submitContactForm')->name('contact');

// Blog
Route::get('/blog', 'App\Http\Controllers\BlogController@index');
Route::get('/details-post/{id}/{slug}', 'App\Http\Controllers\BlogController@show')->name('details-post');

// FAQ
Route::get('/faq', 'App\Http\Controllers\FAQController@index');

// FAQ
Route::get('/application', 'App\Http\Controllers\ApplicationController@index');

