<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Equipment;
use App\Models\Loan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Carbon;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function index(): Response
    {
        $activeLoans = Loan::query()
            ->where('status', 'active')
            ->with(['equipment.category', 'user'])
            ->orderBy('due_at')
            ->get();

        $categories = Category::query()->orderBy('name')->get();

        $overdueByCategory = $categories->map(function (Category $category) use ($activeLoans): array {
            $categoryLoans = $activeLoans->filter(
                fn (Loan $loan): bool => ($loan->equipment->category_id ?? 0) === $category->id
            );

            return [
                'category_id' => $category->id,
                'category_name' => $category->name,
                'active_count' => $categoryLoans->count(),
                'overdue_count' => $categoryLoans->filter(fn (Loan $loan): bool => $loan->isOverdue())->count(),
            ];
        })->values();

        $formattedLoans = $activeLoans->map(function (Loan $loan): array {
            $equipment = $loan->equipment;
            $category = $equipment?->category;

            return [
                'id' => $loan->id,
                'reference' => $loan->reference,
                'due_at' => Carbon::parse($loan->due_at)->toDateString(),
                'is_overdue' => $loan->isOverdue(),
                'extended_once' => (bool) $loan->extended_once,
                'borrower_name' => $loan->user->name ?? '',
                'borrower_type' => $loan->user->borrower_type ?? 'student',
                'equipment_code' => $equipment->inventory_code ?? '',
                'equipment_name' => $equipment->name ?? '',
                'category_name' => $category->name ?? '',
            ];
        })->values();

        return Inertia::render('manager/DashboardIndex', [
            'stats' => [
                'pending_count' => Loan::query()->where('status', 'requested')->count(),
                'active_count' => $activeLoans->count(),
                'overdue_count' => $activeLoans->filter(fn (Loan $loan): bool => $loan->isOverdue())->count(),
                'out_of_service_count' => Equipment::query()->whereIn('condition', ['damaged', 'out_of_service'])->count(),
            ],
            'overdueByCategory' => $overdueByCategory,
            'activeLoans' => $formattedLoans,
        ]);
    }

    public function extend(Loan $loan): RedirectResponse
    {
        if ($loan->status !== 'active') {
            return back()->withErrors([
                'loan' => 'Seul un prêt en cours peut être prolongé.',
            ]);
        }

        if ($loan->extended_once) {
            return back()->withErrors([
                'loan' => 'Ce prêt a déjà été prolongé une fois (maximum autorisé).',
            ]);
        }

        if ($loan->isOverdue()) {
            return back()->withErrors([
                'loan' => 'Impossible de prolonger un prêt déjà en retard.',
            ]);
        }

        $loan->loadMissing('user');
        $extraWeekdays = ($loan->user->borrower_type ?? 'student') === 'staff' ? 10 : 5;
        $newDueAt = Carbon::parse($loan->due_at)->addWeekdays($extraWeekdays)->toDateString();

        $loan->update([
            'due_at' => $newDueAt,
            'extended_once' => true,
        ]);

        return redirect()->route('manager.dashboard');
    }
}
