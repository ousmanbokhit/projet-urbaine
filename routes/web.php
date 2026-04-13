<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\StagiaireController;
use App\Http\Controllers\StageController;
use App\Http\Controllers\DepartementController;
use App\Http\Controllers\EncadrantController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\RapportController;

require __DIR__.'/auth.php';

Route::get('/', fn() => redirect()->route('dashboard'));

Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/notifications', function () {
        $notifications = auth()->user()->notifications()->paginate(20);
        auth()->user()->unreadNotifications->markAsRead();
        return view('notifications.index', compact('notifications'));
    })->name('notifications.index');

    Route::get('/stagiaires', [StagiaireController::class, 'index'])->name('stagiaires.index');
    Route::get('/stagiaires/{stagiaire}', [StagiaireController::class, 'show'])->name('stagiaires.show');
    Route::get('/stagiaires/{stagiaire}/pdf', [StagiaireController::class, 'exportPdf'])->name('stagiaires.pdf');

    Route::get('/stages', [StageController::class, 'index'])->name('stages.index');
    Route::get('/stages/exporter', [StageController::class, 'exporterListe'])->name('stages.exporter');
    Route::get('/stages/{stage}', [StageController::class, 'show'])->name('stages.show');

    Route::get('/departements', [DepartementController::class, 'index'])->name('departements.index');
    Route::get('/encadrants', [EncadrantController::class, 'index'])->name('encadrants.index');

    Route::get('/rapports', [RapportController::class, 'index'])->name('rapports.index');
    Route::get('/rapports/statistiques', [RapportController::class, 'statistiquesJson'])->name('rapports.stats');

    Route::get('/documents/{document}/download', [DocumentController::class, 'download'])->name('documents.download');

    Route::middleware(['role:admin,gestionnaire'])->group(function () {
        Route::get('/stagiaires/create', [StagiaireController::class, 'create'])->name('stagiaires.create');
        Route::post('/stagiaires', [StagiaireController::class, 'store'])->name('stagiaires.store');
        Route::get('/stagiaires/{stagiaire}/edit', [StagiaireController::class, 'edit'])->name('stagiaires.edit');
        Route::put('/stagiaires/{stagiaire}', [StagiaireController::class, 'update'])->name('stagiaires.update');
        Route::delete('/stagiaires/{stagiaire}', [StagiaireController::class, 'destroy'])->name('stagiaires.destroy');

        Route::get('/stages/create', [StageController::class, 'create'])->name('stages.create');
        Route::post('/stages', [StageController::class, 'store'])->name('stages.store');
        Route::get('/stages/{stage}/edit', [StageController::class, 'edit'])->name('stages.edit');
        Route::put('/stages/{stage}', [StageController::class, 'update'])->name('stages.update');
        Route::delete('/stages/{stage}', [StageController::class, 'destroy'])->name('stages.destroy');
        Route::patch('/stages/{stage}/statut', [StageController::class, 'changerStatut'])->name('stages.statut');

        Route::post('/stages/{stage}/documents', [DocumentController::class, 'store'])->name('documents.store');
        Route::delete('/documents/{document}', [DocumentController::class, 'destroy'])->name('documents.destroy');
    });

    Route::middleware(['role:admin'])->group(function () {
        Route::get('/departements/create', [DepartementController::class, 'create'])->name('departements.create');
        Route::post('/departements', [DepartementController::class, 'store'])->name('departements.store');
        Route::get('/departements/{departement}/edit', [DepartementController::class, 'edit'])->name('departements.edit');
        Route::put('/departements/{departement}', [DepartementController::class, 'update'])->name('departements.update');
        Route::delete('/departements/{departement}', [DepartementController::class, 'destroy'])->name('departements.destroy');

        Route::get('/encadrants/create', [EncadrantController::class, 'create'])->name('encadrants.create');
        Route::post('/encadrants', [EncadrantController::class, 'store'])->name('encadrants.store');
        Route::get('/encadrants/{encadrant}/edit', [EncadrantController::class, 'edit'])->name('encadrants.edit');
        Route::put('/encadrants/{encadrant}', [EncadrantController::class, 'update'])->name('encadrants.update');
        Route::delete('/encadrants/{encadrant}', [EncadrantController::class, 'destroy'])->name('encadrants.destroy');
    });
});