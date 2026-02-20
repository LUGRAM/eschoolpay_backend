<?php
//routes api.php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\AnneeScolaireController;
use App\Http\Controllers\Api\EcoleController;
use App\Http\Controllers\Api\ClasseController;
use App\Http\Controllers\Api\EleveController;
use App\Http\Controllers\Api\InscriptionController;
use App\Http\Controllers\Api\ParentProfileController;




Route::middleware('auth:api')->group(function () {
    
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);

    // Routes pour les années scolaires
    Route::apiResource('annees', AnneeScolaireController::class);
    Route::get('annees/actives', [AnneeScolaireController::class, 'actives']);

    // Routes pour les écoles
    Route::apiResource('ecoles', EcoleController::class);

    // Routes pour les classes
    Route::apiResource('classes', ClasseController::class);
    Route::get('ecoles/{id}/classes', [ClasseController::class, 'byEcole']);

    // Routes pour les élèves
    Route::apiResource('eleves', EleveController::class);

    // Routes pour les inscriptions
    Route::apiResource('inscriptions', InscriptionController::class);
    Route::get('eleves/{id}/inscriptions', [InscriptionController::class, 'byEleve']);

    // Routes pour les parents
    Route::get('/parent/profile', [ParentProfileController::class, 'show']);
    Route::put('/parent/profile', [ParentProfileController::class, 'update']);

    /*
    Route::apiResource('paiements', PaiementController::class);
    Route::apiResource('transactions', TransactionController::class);
    Route::apiResource('frais-mensuels', FraisMensuelController::class);
    Route::apiResource('transports', TransportController::class);
*/
});


