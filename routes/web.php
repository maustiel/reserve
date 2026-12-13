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
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;

Route::get('/', function (): Response {
    $availableQuery = Equipment::query()
        ->whereIn('condition', ['good', 'worn'])
        ->whereDoesntHave('openLoan');

    $availableCount = (clone $availableQuery)->count();

    $featuredEquipment = $availableQuery
        ->with('category:id,name')
        ->orderBy('inventory_code')
        ->limit(6)
        ->get(['id', 'inventory_code', 'name', 'condition', 'location', 'category_id'])
        ->map(fn (Equipment $equipment): array => [
            'id' => $equipment->id,
            'inventory_code' => $equipment->inventory_code,
            'name' => $equipment->name,
            'condition' => $equipment->condition,
            'location' => $equipment->location,
            'category' => $equipment->category?->name,
        ])
        ->values()
        ->all();

    return Inertia::render('public/Home', [
        'availableCount' => $availableCount,
        'categoriesCount' => Category::query()->count(),
        'featuredEquipment' => $featuredEquipment,
    ]);
})->name('home');

Route::inertia('mentions-legales', 'public/Legal')->name('legal');
Route::inertia('a-propos', 'public/About')->name('about');

// --- Redirection tableau de bord selon le rôle ---
Route::get('/dashboard', function (Request $request): RedirectResponse {
    $user = $request->user();

    if ($user instanceof User && $user->role === 'manager') {
        return redirect()->route('manager.dashboard');
    }

    return redirect()->route('borrower.catalog.index');
})->middleware(['auth'])->name('dashboard');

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
    Route::delete('/borrowers/{user}', [BorrowerController::class, 'destroy'])->name('borrowers.destroy');
});

// --- Routes Suivi & Remise (Maurin) ---
Route::middleware(['auth', 'role:borrower'])->prefix('borrower')->name('borrower.')->group(function () {
    Route::get('/loans', [LoanController::class, 'index'])->name('loans.index');
    Route::get('/loans/{loan}', [LoanController::class, 'show'])->name('loans.show');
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
});

// En ligne, l'application renvoie elle-même les fichiers du disque public, à l'adresse /fichiers/...
// Elle cherche d'abord parmi les fichiers livrés avec le code (ceux du seeder), puis dans le bucket.
Route::get('fichiers/{path}', function (string $path) {
    abort_if(str_contains($path, '..'), 404);

    $shipped = Storage::build(['driver' => 'local', 'root' => storage_path('app/public')]);
    $disk = $shipped->exists($path) ? $shipped : Storage::disk('public');

    abort_unless($disk->exists($path), 404);

    return $disk->response($path, null, ['Cache-Control' => 'public, max-age=86400']);
})->where('path', '.*')->name('files.show');

require __DIR__.'/settings.php';
