<?php

use Illuminate\Support\Facades\Route;

// Models
use App\Models\Specialite;
use App\Models\Medecin;

// Patient Controllers
use App\Http\Controllers\Patient\PatientDashboardController;
use App\Http\Controllers\Patient\PatientMedecinController;
use App\Http\Controllers\Patient\PatientRendezVousController;
use App\Http\Controllers\Patient\PatientAiRecommendationController;

// Admin Controllers
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminMedecinController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\Admin\AdminRendezVousController;

// Médecin Controllers
use App\Http\Controllers\Medecin\MedecinDashboardController;
use App\Http\Controllers\Medecin\MedecinRendezVousController;
use App\Http\Controllers\MedecinDisponibiliteController;

// AI
use App\Http\Controllers\AiAssistantController;


/*
|--------------------------------------------------------------------------
| PUBLIC ROUTES
|--------------------------------------------------------------------------
*/

Route::post('/ai-assistant/message', [AiAssistantController::class, 'message'])
    ->name('ai.assistant.message');

Route::get('/', function () {
    $specialites = Specialite::all();

    $medecins = Medecin::with(['user', 'specialite'])
        ->where('actif', true)
        ->take(3)
        ->get();

    return view('welcome', compact('specialites', 'medecins'));
});


/*
|--------------------------------------------------------------------------
| DASHBOARD REDIRECTION
|--------------------------------------------------------------------------
*/

Route::get('/dashboard', function () {
    if (auth()->user()->role === 'admin') {
        return redirect()->route('admin.dashboard');
    }

    if (auth()->user()->role === 'medecin') {
        return redirect()->route('medecin.dashboard');
    }

    return redirect()->route('patient.dashboard');
})->middleware(['auth'])->name('dashboard');


/*
|--------------------------------------------------------------------------
| PUBLIC MÉDECINS
|--------------------------------------------------------------------------
*/

Route::get('/nos-medecins', [PatientMedecinController::class, 'index'])
    ->name('public.medecins.index');

Route::get('/nos-medecins/{medecin}', [PatientMedecinController::class, 'show'])
    ->middleware('auth')
    ->name('public.medecins.show');


/*
|--------------------------------------------------------------------------
| PATIENT ROUTES
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:patient'])
    ->prefix('patient')
    ->name('patient.')
    ->group(function () {

        Route::get('/dashboard', [PatientDashboardController::class, 'index'])
            ->name('dashboard');

        Route::get('/medecins', [PatientMedecinController::class, 'index'])
            ->name('medecins.index');

        Route::get('/medecins/{medecin}', [PatientMedecinController::class, 'show'])
            ->name('medecins.show');

        Route::get('/medecins/{medecin}/available-slots', [PatientRendezVousController::class, 'availableSlots'])
            ->name('medecins.available-slots');

        Route::get('/rendezvous', [PatientRendezVousController::class, 'index'])
            ->name('rendezvous.index');

        Route::post('/rendezvous', [PatientRendezVousController::class, 'store'])
            ->name('rendezvous.store');

        Route::get('/rendezvous/{rendezVous}/edit', [PatientRendezVousController::class, 'edit'])
            ->name('rendezvous.edit');

        Route::put('/rendezvous/{rendezVous}', [PatientRendezVousController::class, 'update'])
            ->name('rendezvous.update');

        Route::patch('/rendezvous/{rendezVous}/cancel', [PatientRendezVousController::class, 'cancel'])
            ->name('rendezvous.cancel');

        Route::post('/ai/recommend-doctor', [PatientAiRecommendationController::class, 'recommend'])
            ->name('ai.recommend.doctor');
    });


/*
|--------------------------------------------------------------------------
| ADMIN ROUTES
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/dashboard', [AdminDashboardController::class, 'index'])
            ->name('dashboard');

        Route::resource('/medecins', AdminMedecinController::class);

        Route::get('/users', [AdminUserController::class, 'index'])
            ->name('users.index');

        Route::delete('/users/{user}', [AdminUserController::class, 'destroy'])
            ->name('users.destroy');

        Route::get('/rendezvous', [AdminRendezVousController::class, 'index'])
            ->name('rendezvous.index');

        Route::patch('/rendezvous/{rendezVous}/status', [AdminRendezVousController::class, 'updateStatus'])
            ->name('rendezvous.status');

        Route::delete('/rendezvous/{rendezVous}', [AdminRendezVousController::class, 'destroy'])
            ->name('rendezvous.destroy');
    });


/*
|--------------------------------------------------------------------------
| MÉDECIN ROUTES
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:medecin'])
    ->prefix('medecin')
    ->name('medecin.')
    ->group(function () {

        Route::get('/dashboard', [MedecinDashboardController::class, 'index'])
            ->name('dashboard');

        Route::get('/rendezvous', [MedecinRendezVousController::class, 'index'])
            ->name('rendezvous.index');

        Route::get('/rendezvous/{rendezVous}', [MedecinRendezVousController::class, 'show'])
            ->name('rendezvous.show');

        Route::patch('/rendezvous/{rendezVous}/confirm', [MedecinRendezVousController::class, 'confirm'])
            ->name('rendezvous.confirm');

        Route::patch('/rendezvous/{rendezVous}/reject', [MedecinRendezVousController::class, 'reject'])
            ->name('rendezvous.reject');

        Route::delete('/rendezvous/{rendezVous}', [MedecinRendezVousController::class, 'destroy'])
            ->name('rendezvous.destroy');

        Route::get('/disponibilites', [MedecinDisponibiliteController::class, 'edit'])
            ->name('disponibilites.edit');

        Route::put('/disponibilites', [MedecinDisponibiliteController::class, 'update'])
            ->name('disponibilites.update');
    });


require __DIR__.'/auth.php';