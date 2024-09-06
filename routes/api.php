<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\Api\ApiAuthController;
use App\Http\Controllers\Api\ApiCommandeController;
use App\Http\Controllers\Api\ApiExpeditionController;
use App\Http\Controllers\Api\ApiStatusController;
use App\Http\Controllers\Api\ApiClientController;
use App\Http\Controllers\Api\ApiAccueilController;

Route::post('login', [ApiAuthController::class, 'login']);
Route::post('logout', [ApiAuthController::class, 'logout'])->middleware('auth:sanctum');
Route::post('forgot-password', [ApiAuthController::class, 'forgotPassword']);
Route::post('verify-code', [ApiAuthController::class, 'verifyCode']);
Route::post('reset-password/{token}', [ApiAuthController::class, 'resetPassword']);


Route::middleware('auth:sanctum')->group(function () {
    // Dashboard
    Route::get('dashboard', [ApiAccueilController::class, 'index']);
    Route::get('admin/dashboard', [ApiAccueilController::class, 'indexAdmin']);
    Route::get('member/dashboard', [ApiAccueilController::class, 'indexMembre']);

    // Commandes
    Route::get('/commandes', [ApiCommandeController::class, 'commandes']);
    Route::get('/details-commandes/{id}', [ApiCommandeController::class, 'detailsCommande']);
    Route::post('/commandes', [ApiCommandeController::class, 'ajouterCommande']);
    
    Route::get('commandes/en-attente', [ApiCommandeController::class, 'commandesEnAttentes']);
    Route::get('commandes/en-expedition', [ApiCommandeController::class, 'commandesEnExpeditions']);
    Route::get('commandes/receptionnees', [ApiCommandeController::class, 'commandesReceptionnees']);
    Route::get('commandes/livrees', [ApiCommandeController::class, 'commandesLivrees']);
    
    Route::post('commandes/{id}/envoi', [ApiCommandeController::class, 'setCommandeStatusEnvoi']);
    Route::post('commandes/{id}/arriver', [ApiCommandeController::class, 'setCommandeStatusArriver']);
    Route::post('commandes/{id}/reception', [ApiCommandeController::class, 'setCommandeStatusReception']);
    Route::delete('/commandes/{id}', [ApiCommandeController::class, 'supprimerCommande']);
    
    // Expéditions
    Route::get('/expeditions', [ApiExpeditionController::class, 'expeditions']);
    Route::get('/details-expeditions/{id}', [ApiExpeditionController::class, 'detailsExpeditions']);
    Route::post('/expeditions', [ApiExpeditionController::class, 'ajouterCommande']);
    
   
    
    Route::post('expeditions/{id}/envoi', [ApiExpeditionController::class, 'setExpeditionStatusEnvoi']);
    Route::post('expeditions/{id}/arriver', [ApiExpeditionController::class, 'setExpeditionStatusArriver']);
    Route::post('expeditions/{id}/reception', [ApiExpeditionController::class, 'setExpeditionStatusReception']);
    Route::delete('/expeditions/{id}', [ApiExpeditionController::class, 'supprimerExpedition']);
    
    
    // Clients
    Route::get('clients', [ApiClientController::class, 'getAllClient']);
    Route::get('clients/particuliers', [ApiClientController::class, 'getListClient']);
    Route::get('clients/entreprises', [ApiClientController::class, 'getListEntreprise']);
    
    
    // Update status
    Route::post('/update-status', [ApiStatusController::class, 'updateStatus']);
});


Route::get('expeditions/en-attente', [ApiExpeditionController::class, 'expeditionsEnAttentes']);
Route::get('expeditions/en-expedition', [ApiExpeditionController::class, 'expeditionsEnExpeditions']);
Route::get('expeditions/receptionnees', [ApiExpeditionController::class, 'expeditionsReceptionnees']);
Route::get('expeditions/livrees', [ApiExpeditionController::class, 'expeditionsLivrees']);