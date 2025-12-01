<?php 
use App\Http\Controllers\AboutMeController;
use App\Http\Controllers\CvController;
use App\Http\Controllers\ExperienceController;
use App\Http\Controllers\FeaturedProjectController;
use App\Http\Controllers\CertificatController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ContactMeController;

Route::post('/contact', [ContactMeController::class, 'store']);
Route::get('/contact', [ContactMeController::class, 'index']);
Route::delete('/contact/{id}', [ContactMeController::class, 'destroy']);

Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/profile', [AuthController::class, 'profile']);
});


Route::resource('certificats', CertificatController::class);

Route::resource('featured-projects', FeaturedProjectController::class);

Route::get('/experiences', [ExperienceController::class, 'index']);
Route::post('/experiences', [ExperienceController::class, 'store']);
Route::put('/experiences/{id}', [ExperienceController::class, 'update']);
Route::delete('/experiences/{id}', [ExperienceController::class, 'destroy']);



Route::get('/cv', [CvController::class, 'index']); // Récupérer info du CV
Route::post('/cv', [CvController::class, 'updateOrCreate']); // Importer / Mettre à jour
Route::get('/cv/download', [CvController::class, 'download']); // Télécharger



Route::get('/about-me', [AboutMeController::class, 'index']);
Route::post('/about-me', [AboutMeController::class, 'updateOrCreate']);
