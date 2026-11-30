<?php

namespace App\Http\Controllers\Borrower;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Equipment;
use App\Models\Loan;
use App\Models\User;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Inertia\Inertia;
use Inertia\Response;

class LoanRequestController extends Controller
{
    public function index(Request $request): Response
    {
        $query = Equipment::query()
            ->with(['category', 'openLoan'])
            ->orderBy('inventory_code');

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->integer('category_id'));
        }

        return Inertia::render('borrower/CatalogIndex', [
            'equipment' => $query->get(),
            'categories' => Category::query()->orderBy('name')->get(),
            'filters' => [
                'category_id' => $request->filled('category_id') ? $request->integer('category_id') : '',
            ],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'equipment_id' => ['required', 'integer', 'exists:equipment,id'],
            'due_at' => ['required', 'date', 'after_or_equal:today'],
            'purpose' => ['required', 'string', 'max:255'],
        ]);

        $user = $request->user();
        if (! $user instanceof User) {
            abort(403);
        }

        // Règlement art. 4 : blocage si l'emprunteur a déjà un prêt en retard
        $hasOverdueLoan = $user->loans()
            ->where('status', 'active')
            ->whereDate('due_at', '<', now()->toDateString())
            ->exists();

        if ($hasOverdueLoan) {
            return back()->withErrors([
                'equipment_id' => 'Vous avez un prêt en retard. Vous ne pouvez pas emprunter tant qu’il n’est pas rendu.',
            ]);
        }

        // Règlement art. 4 : durée max 5 jours ouvrables (étudiant) / 10 jours ouvrables (personnel)
        $maxWeekdays = $user->borrower_type === 'staff' ? 10 : 5;
        $maxDueDate = now()->startOfDay()->addWeekdays($maxWeekdays);
        $dueAt = Carbon::parse($request->string('due_at')->toString())->startOfDay();

        if ($dueAt->gt($maxDueDate)) {
            return back()->withErrors([
                'due_at' => "La durée maximale est de {$maxWeekdays} jours ouvrables.",
            ]);
        }

        $equipment = Equipment::query()->with('openLoan')->findOrFail($request->integer('equipment_id'));

        // Règlement art. 7 : appareil abîmé ou hors service non empruntable
        if (in_array($equipment->condition, ['damaged', 'out_of_service'], true)) {
            return back()->withErrors([
                'equipment_id' => 'Cet appareil est abîmé ou hors service et ne peut pas être emprunté.',
            ]);
        }

        // Règle R1 : un seul prêt ouvert à la fois (requested ou active)
        if ($equipment->openLoan !== null) {
            $openDueDate = Carbon::parse($equipment->openLoan->due_at);
            $openDueDate->locale('fr');
            $formattedDate = $openDueDate->translatedFormat('l j F');

            return back()->withErrors([
                'equipment_id' => "Cet appareil est déjà prêté. Il est attendu le {$formattedDate}.",
            ]);
        }

        // Génération d'une référence unique (ex: 2026-089)
        $nextNumber = Loan::query()->count() + 1;
        do {
            $reference = sprintf('%d-%03d', now()->year, $nextNumber);
            $nextNumber++;
        } while (Loan::query()->where('reference', $reference)->exists());

        // Double sécurité contre deux demandes envoyées au même moment (index unique SQLite)
        try {
            Loan::create([
                'reference' => $reference,
                'equipment_id' => $equipment->id,
                'user_id' => $user->id,
                'status' => 'requested',
                'purpose' => $request->string('purpose')->toString(),
                'requested_at' => now(),
                'due_at' => $dueAt->toDateString(),
            ]);
        } catch (UniqueConstraintViolationException) {
            return back()->withErrors([
                'equipment_id' => 'Cet appareil vient tout juste d’être demandé par une autre personne.',
            ]);
        }

        return redirect()->route('borrower.catalog.index');
    }
}
