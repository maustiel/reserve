<?php

use App\Http\Controllers\Borrower\LoanController;
use App\Http\Controllers\Borrower\LoanRequestController;
use App\Http\Controllers\Manager\BorrowerController;
use App\Http\Controllers\Manager\DashboardController;
use App\Http\Controllers\Manager\EquipmentController;
use App\Http\Controllers\Manager\EquipmentExportController;
use App\Http\Controllers\Manager\HandoverController;
use App\Http\Controllers\Manager\LoanReturnController;
use App\Http\Controllers\Manager\LoanSheetController;
use App\Models\Category;
use App\Models\Equipment;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use Inertia\Response;

Route::get('/', function (): Response {
    $availableCount = Equipment::query()
        ->whereIn('condition', ['good', 'worn'])
        ->whereDoesntHave('openLoan')
        ->count();

    return Inertia::render('public/Home', [
        'availableCount' => $availableCount,
        'categoriesCount' => Category::query()->count(),
    ]);
})->name('home');

// Route::inertia('/', 'Welcome')->name('home');

Route::inertia('mentions-legales', 'public/Legal')->name('legal');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::inertia('dashboard', 'Dashboard')->name('dashboard');
});

Route::inertia('a-propos', 'public/About')->name('about');

// --- Routes Inventaire (Sara) ---
Route::middleware(['auth', 'role:manager'])->prefix('manager')->name('manager.')->group(function () {
    Route::get('/equipment', [EquipmentController::class, 'index'])->name('equipment.index');
    Route::post('/equipment', [EquipmentController::class, 'store'])->name('equipment.store');
    Route::put('/equipment/{equipment}', [EquipmentController::class, 'update'])->name('equipment.update');
});

// --- Routes Emprunteurs (Maurin) ---
Route::middleware(['auth', 'role:manager'])->prefix('manager')->name('manager.')->group(function () {
    Route::get('/borrowers', [BorrowerController::class, 'index'])->name('borrowers.index');
    Route::post('/borrowers', [BorrowerController::class, 'store'])->name('borrowers.store');
});

// --- Routes Suivi & Remise (Maurin) ---
Route::middleware(['auth', 'role:borrower'])->prefix('borrower')->name('borrower.')->group(function () {
    Route::get('/loans', [LoanController::class, 'index'])->name('loans.index');
});

Route::middleware(['auth', 'role:manager'])->prefix('manager')->name('manager.')->group(function () {
    Route::get('/handovers', [HandoverController::class, 'index'])->name('handovers.index');
    Route::post('/handovers/{loan}', [HandoverController::class, 'store'])->name('handovers.store');
});
// --- Routes Demandes de prêt (Sara) ---
Route::middleware(['auth', 'role:borrower'])->prefix('borrower')->name('borrower.')->group(function () {
    Route::get('/catalog', [LoanRequestController::class, 'index'])->name('catalog.index');
    Route::post('/loans', [LoanRequestController::class, 'store'])->name('loans.store');
});

// --- Routes Tableau de bord & Prolongation (Maurin) ---
Route::middleware(['auth', 'role:manager'])->prefix('manager')->name('manager.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/loans/{loan}/extend', [DashboardController::class, 'extend'])->name('loans.extend');
});
// --- Routes Retours et Constats (Sara) ---
Route::middleware(['auth', 'role:manager'])->prefix('manager')->name('manager.')->group(function () {
    Route::get('/returns', [LoanReturnController::class, 'index'])->name('returns.index');
    Route::post('/returns/{loan}', [LoanReturnController::class, 'store'])->name('returns.store');
});

// --- Routes Export CSV (Sara) ---
Route::middleware(['auth', 'role:manager'])->prefix('manager')->name('manager.')->group(function () {
    Route::get('/equipment/export', [EquipmentExportController::class, 'export'])->name('equipment.export');
});

// --- Routes Fiches imprimables (Maurin) ---
Route::middleware(['auth', 'role:manager'])->prefix('manager')->name('manager.')->group(function () {
    Route::get('/loans', [LoanSheetController::class, 'index'])->name('loans.index');
    Route::get('/loans/{loan}/sheet', [LoanSheetController::class, 'show'])->name('loans.sheet');

}); // --- Routes Export CSV (Sara) ---
Route::middleware(['auth', 'role:manager'])->prefix('manager')->name('manager.')->group(function () {
    Route::get('/equipment/export', [EquipmentExportController::class, 'export'])->name('equipment.export');
});

// --- Routes Fiches imprimables (Maurin) ---
Route::middleware(['auth', 'role:manager'])->prefix('manager')->name('manager.')->group(function () {
    Route::get('/loans', [LoanSheetController::class, 'index'])->name('loans.index');
    Route::get('/loans/{loan}/sheet', [LoanSheetController::class, 'show'])->name('loans.sheet');
});

require __DIR__.'/settings.php';
