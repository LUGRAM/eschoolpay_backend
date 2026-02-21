<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\AnneeScolaireController;
use App\Http\Controllers\Api\EcoleController;
use App\Http\Controllers\Api\ClasseController;
use App\Http\Controllers\Api\EleveController;
use App\Http\Controllers\Api\InscriptionController;
use App\Http\Controllers\Api\ParentProfileController;

/*
|--------------------------------------------------------------------------
| Routes publiques 
|--------------------------------------------------------------------------
*/

    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);

/*
|--------------------------------------------------------------------------
| Routes protégées (JWT / Passport)
|--------------------------------------------------------------------------
*/

Route::middleware('auth:api')->group(function () {

    // Auth utilisateur connecté
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);

    /*
    |--------------------------------------------------------------------------
    | Années scolaires
    |--------------------------------------------------------------------------
    */
    Route::get('annees/actives', [AnneeScolaireController::class, 'actives']);
    Route::apiResource('annees', AnneeScolaireController::class);

    /*
    |--------------------------------------------------------------------------
    | Écoles
    |--------------------------------------------------------------------------
    */
    Route::apiResource('ecoles', EcoleController::class);

    /*
    |--------------------------------------------------------------------------
    | Classes
    |--------------------------------------------------------------------------
    */
    Route::get('ecoles/{id}/classes', [ClasseController::class, 'byEcole']);
    Route::apiResource('classes', ClasseController::class);

    /*
    |--------------------------------------------------------------------------
    | Élèves
    |--------------------------------------------------------------------------
    */
    Route::apiResource('eleves', EleveController::class);

    /*
    |--------------------------------------------------------------------------
    | Inscriptions
    |--------------------------------------------------------------------------
    */
    Route::get('eleves/{id}/inscriptions', [InscriptionController::class, 'byEleve']);
    Route::apiResource('inscriptions', InscriptionController::class);

    /*
    |--------------------------------------------------------------------------
    | Profil parent
    |--------------------------------------------------------------------------
    */
    Route::get('parent/profile', [ParentProfileController::class, 'show']);
    Route::put('parent/profile', [ParentProfileController::class, 'update']);

});


    /*
    |--------------------------------------------------------------------------
    | Api restantes à implémenter
    |--------------------------------------------------------------------------
    */    

    /*
    Route::apiResource('paiements', PaiementController::class);
    Route::apiResource('transactions', TransactionController::class);
    Route::apiResource('frais-mensuels', FraisMensuelController::class);
    Route::apiResource('transports', TransportController::class);
*/