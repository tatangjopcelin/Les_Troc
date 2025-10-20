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
use App\Http\Controllers\GroupController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\BadgeController;
use App\Http\Controllers\AvailabilityController;
use App\Http\Controllers\CvController;
use App\Http\Controllers\PdfController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\OpportunityController;
<<<<<<< HEAD
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\HousingController;
use App\Http\Controllers\LetterController;
use App\Http\Controllers\LetterTemplateController;
=======
>>>>>>> 9910cd15bd00d4c0ee48152493c2d982ab08468f



Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/forgot-password', [PasswordResetController::class, 'createResetLink']);
Route::post('/reset-password', [PasswordResetController::class, 'reset']);

Route::middleware(['auth:sanctum'])->group(function () {
    // Routes réservées aux admins (vérification faite dans AdminController)
    Route::get('/users', [AdminController::class, 'listUsers']);
    Route::post('/promote/{id}', [AdminController::class, 'promoteToAdmin']);
    Route::post('/demote/{id}', [AdminController::class, 'demoteFromAdmin']);
    Route::delete('/delete/{id}', [AdminController::class, 'deleteUser']);

    // Authentification
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);
    Route::put('/update-profile', [AuthController::class, 'updateProfile']);

    // Compétences de l'utilisateur
    Route::get('/user/competences', [UserCompetenceController::class, 'index']);
    Route::post('/user/competences', [UserCompetenceController::class, 'store']);
    Route::delete('/user/competences', [UserCompetenceController::class, 'destroy']);
    Route::put('/user/competences', [UserCompetenceController::class, 'update']);


    
    Route::get('/notifications', [AuthController::class, 'getNotifications']);
    Route::get('badges/{userId}', [BadgeController::class, 'index']);

    // Routes pour les groupes
    Route::get('/groups', [GroupController::class, 'index']);
    Route::get('/groups/{group}', [GroupController::class, 'show']);
    Route::post('/groups', [GroupController::class, 'create']);
    Route::post('/groups/{group}/invite', [GroupController::class, 'inviteUser']);
    Route::post('/groups/remove/{group}', [GroupController::class, 'removeUser']);
    Route::post('/groups/messages/{group}', [GroupController::class, 'sendMessage']);
    Route::get('/groups/messages/{group}', [GroupController::class, 'listMessages']);


    // Autres ressources
    Route::apiResource('competences', CompetenceController::class);
    Route::apiResource('exchanges', ExchangeController::class);
    Route::apiResource('messages', MessageController::class);
    Route::apiResource('points', PointController::class);

    Route::get('/availabilities', [AvailabilityController::class, 'index']);
    Route::post('/availabilities', [AvailabilityController::class, 'store']);
    Route::delete('/availabilities/{id}', [AvailabilityController::class, 'destroy']);
    Route::put('/availabilities/{id}', [AvailabilityController::class, 'update']);
    Route::post('/availabilities/{id}/competences', [AvailabilityController::class, 'attachCompetence']);

    Route::get('/cvs', [CvController::class, 'index']);
    Route::get('/cvs/{id}', [CvController::class, 'show']);
    Route::post('/cvs', [CvController::class, 'store']);
    Route::put('/cvs/{id}', [CvController::class, 'update']);
    Route::delete('/cvs/{id}', [CvController::class, 'destroy']);


    Route::post('/pdf/merge', [PdfController::class, 'merge']);
    Route::post('/pdf/extract', [PdfController::class, 'extractPage']);
    Route::post('/pdf/sign', [PdfController::class, 'sign']);
    Route::delete('/pdf/delete', [PdfController::class, 'delete']);
    Route::post('/pdf/edit', [PdfController::class, 'edit']);
    Route::get('/pdf/download/{filename}', [PdfController::class, 'download']);

    Route::delete('/users/{id}', [UserController::class, 'destroy']);

    Route::post('/opportunities', [OpportunityController::class, 'store']);
    Route::put('/opportunities/{opportunity}', [OpportunityController::class, 'update']);
    Route::delete('/opportunities/{opportunity}', [OpportunityController::class, 'destroy']);
    Route::get('/opportunities/my', [OpportunityController::class, 'myOpportunities']);
<<<<<<< HEAD
=======

>>>>>>> 9910cd15bd00d4c0ee48152493c2d982ab08468f

    Route::post('articles', [ArticleController::class, 'store']);  
    Route::get('articles/{id}', [ArticleController::class, 'show']); 
    Route::put('articles/{id}', [ArticleController::class, 'update']); 
    Route::delete('articles/{id}', [ArticleController::class, 'destroy']); 
    Route::get('articlese', [ArticleController::class, 'myArticles']);


           // liste tous les logements
     Route::get('/housings/{id}', [HousingController::class, 'show']); // voir un logement
     Route::post('/housings', [HousingController::class, 'store']);    // créer un logement
     Route::put('/housings/{id}', [HousingController::class, 'update']); // modifier
     Route::delete('/housings/{id}', [HousingController::class, 'destroy']); // supprimer

     Route::get('/my-housings', [HousingController::class, 'myHousings']); // logements du user

      // Lettres de motivation (perso)
    Route::get('/letters', [LetterController::class, 'index']);
    Route::post('/letters', [LetterController::class, 'store']);
    Route::get('/letters/{id}', [LetterController::class, 'show']);
    Route::put('/letters/{id}', [LetterController::class, 'update']);
    Route::delete('/letters/{id}', [LetterController::class, 'destroy']);

    // Modèles de lettres
    Route::get('/letter-templates', [LetterTemplateController::class, 'index']);
    Route::get('/letter-templates/{id}', [LetterTemplateController::class, 'show']);
    Route::post('/letter-templates', [LetterTemplateController::class, 'store']);   // admin only
    Route::put('/letter-templates/{id}', [LetterTemplateController::class, 'update']); // admin only
    Route::delete('/letter-templates/{id}', [LetterTemplateController::class, 'destroy']); // admin only


     

});
   Route::get('/Allusers/competences', [UserController::class, 'allUsersWithCompetences']);
   Route::get('/search', [SearchController::class, 'search']);
   Route::get('/opportunities', [OpportunityController::class, 'index']);
   Route::get('/opportunities/{opportunity}', [OpportunityController::class, 'show']);
<<<<<<< HEAD
   Route::get('articles', [ArticleController::class, 'index']);
   Route::get('/housings', [HousingController::class, 'index']);

   
=======

>>>>>>> 9910cd15bd00d4c0ee48152493c2d982ab08468f



