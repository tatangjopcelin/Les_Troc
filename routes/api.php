<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CompetenceController;
use App\Http\Controllers\UserCompetenceController;
use App\Http\Controllers\ExchangeController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\PointController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\SearchController;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware(['auth:sanctum'])->group(function () {
    // Routes réservées aux admins (vérification faite dans AdminController)
    Route::get('/users', [AdminController::class, 'listUsers']);
    Route::post('/promote/{id}', [AdminController::class, 'promoteToAdmin']);
    Route::post('/demote/{id}', [AdminController::class, 'demoteFromAdmin']);
    Route::delete('/delete/{id}', [AdminController::class, 'deleteUser']);

    // Authentification
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);

    // Compétences de l'utilisateur
    Route::get('/user/competences', [UserCompetenceController::class, 'index']);
    Route::post('/user/competences', [UserCompetenceController::class, 'store']);
    Route::delete('/user/competences', [UserCompetenceController::class, 'destroy']);
    Route::put('/user/competences', [UserCompetenceController::class, 'update']);


    Route::get('/search', [SearchController::class, 'search']);



    // Autres ressources
    Route::apiResource('competences', CompetenceController::class);
    Route::apiResource('exchanges', ExchangeController::class);
    Route::apiResource('messages', MessageController::class);
    Route::apiResource('points', PointController::class);
});

