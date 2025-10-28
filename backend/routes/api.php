<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\ClubController;
use App\Http\Controllers\API\EvenementController;
use App\Http\Controllers\API\InscriptionController;
use App\Models\InscriptionClub;
use App\Models\InscriptionEvenement;
use App\Models\Club;
use App\Models\Evenement;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login',    [AuthController::class, 'login']);
Route::get('/clubs/{id}/stats', [ClubController::class, 'stats'])->middleware('auth:sanctum');


Route::middleware('auth:sanctum')->group(function () {
    Route::get('/me',     [AuthController::class, 'me']);
    Route::post('/logout',[AuthController::class, 'logout']);
    
    // Routes pour récupérer les inscriptions de l'utilisateur connecté
    Route::get('/mes-inscriptions-clubs', function (Request $request) {
        return InscriptionClub::with('club')->where('user_id', $request->user()->id)->get()->pluck('club');
    });
    Route::get('/mes-inscriptions-evenements', function (Request $request) {
        return InscriptionEvenement::with('evenement')->where('user_id', $request->user()->id)->get()->pluck('evenement');
    });
});


Route::middleware(['auth:sanctum'])->group(function () {
    Route::get('/clubs',         [ClubController::class, 'index']);
    Route::get('/clubs/{id}',    [ClubController::class, 'show']);

    Route::middleware('role:responsable')->group(function () {
        Route::post('/clubs',        [ClubController::class, 'store']);
        Route::put('/clubs/{id}',    [ClubController::class, 'update']);
        Route::delete('/clubs/{id}', [ClubController::class, 'destroy']);
    });
});

Route::middleware(['auth:sanctum'])->group(function () {
    Route::get('/evenements',        [EvenementController::class, 'index']);
    Route::get('/evenements/{id}',   [EvenementController::class, 'show']);

    Route::middleware('role:responsable')->group(function () {
        Route::post('/evenements',        [EvenementController::class, 'store']);
        Route::put('/evenements/{id}',    [EvenementController::class, 'update']);
        Route::delete('/evenements/{id}', [EvenementController::class, 'destroy']);
    });
});

Route::middleware(['auth:sanctum', 'role:etudiant'])->group(function () {
    // Inscriptions clubs
    Route::post('/clubs/{club_id}/inscription',    [InscriptionController::class, 'inscrireClub']);
    Route::delete('/clubs/{club_id}/inscription',  [InscriptionController::class, 'desinscrireClub']);

    // Inscriptions événements
    Route::post('/evenements/{id}/inscription',    [InscriptionController::class, 'inscrireEvenement']);
    Route::delete('/evenements/{id}/inscription',  [InscriptionController::class, 'desinscrireEvenement']);
});