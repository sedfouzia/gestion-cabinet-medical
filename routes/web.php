<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\MedecinController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\FactureController;
use App\Http\Controllers\RendezVousController;
use App\Http\Controllers\OrdonnanceController;

// ─── Redirection racine ────────────────────────────────────────────────────
Route::get('/', function () {
    return redirect()->route('login');
});

// ─── Authentification ─────────────────────────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.post')->middleware('throttle:5,1');
    Route::get('/forgot-password', [ForgotPasswordController::class, 'showForgotPasswordForm'])->name('password.request');
    Route::post('/forgot-password', [ForgotPasswordController::class, 'sendResetLink'])->name('password.email');
    Route::get('/reset-password/{token}', [ResetPasswordController::class, 'showResetForm'])->name('password.reset');
    Route::post('/reset-password', [ResetPasswordController::class, 'resetPassword'])->name('password.update');
});

Route::post('/logout', [LoginController::class, 'logout'])->name('admin.logout')->middleware('auth');

// ─── Routes ADMIN ──────────────────────────────────────────────────────────
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');
    Route::get('/profile', [AdminController::class, 'profile'])->name('profile');
    Route::resource('patients', PatientController::class);
    Route::resource('factures', FactureController::class);
     Route::get('factures/{facture}/pdf', [FactureController::class, 'pdf'])->name('medecin.factures.pdf');
    Route::resource('ordonnances', OrdonnanceController::class);
    Route::get('ordonnances/{ordonnance}/pdf', [OrdonnanceController::class, 'pdf'])->name('ordonnances.pdf');
    Route::resource('rendezvous', RendezVousController::class)
        ->parameters(['rendezvous' => 'rendezvous']);


});

// ─── Routes MÉDECIN ────────────────────────────────────────────────────────
Route::prefix('medecin')->name('medecin.')->middleware(['auth', 'role:medecin'])->group(function () {
    Route::get('/dashboard', [MedecinController::class, 'index'])->name('dashboard');
    Route::resource('patients', PatientController::class);
    Route::resource('ordonnances', OrdonnanceController::class);
    Route::get('ordonnances/{ordonnance}/pdf', [OrdonnanceController::class, 'pdf'])->name('ordonnances.pdf');
    Route::resource('rendezvous', RendezVousController::class);
   Route::resource('factures', FactureController::class);
    Route::get('factures/{facture}/pdf', [FactureController::class, 'pdf'])->name('medecin.factures.pdf');
});

// ─── Routes PATIENT ────────────────────────────────────────────────────────
Route::prefix('patient')->name('patient.')->middleware(['auth', 'role:patient'])->group(function () {
    Route::get('/dashboard', [PatientController::class, 'dashboard'])->name('dashboard');
    Route::get('/ordonnances', [OrdonnanceController::class, 'index'])->name('ordonnances.index');
    Route::get('/factures', [FactureController::class, 'index'])->name('factures.index');
    Route::resource('rendezvous', RendezVousController::class)->only(['index', 'create', 'store']); // ✅ patient.rendezvous.index
});