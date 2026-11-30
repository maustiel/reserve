<?php

namespace App\Http\Controllers\Borrower;

use App\Http\Controllers\Controller;
use App\Models\Loan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Inertia\Inertia;
use Inertia\Response;

class LoanController extends Controller
{
    public function index(Request $request): Response
    {
        $user = $request->user();
        if (! $user instanceof User) {
            abort(403);
        }

        $loans = $user->loans()
            ->with(['equipment.category', 'inspections'])
            ->latest('requested_at')
            ->get()
            ->map(fn (Loan $loan): array => [
                'id' => $loan->id,
                'reference' => $loan->reference,
                'status' => $loan->status,
                'purpose' => $loan->purpose,
                'due_at' => Carbon::parse($loan->due_at)->toDateString(),
                'is_overdue' => $loan->isOverdue(),
                'equipment_code' => $loan->equipment->inventory_code ?? '',
                'equipment_name' => $loan->equipment->name ?? '',
                'category_name' => $loan->equipment?->category->name ?? '',
            ]);

        return Inertia::render('borrower/MyLoans', [
            'loans' => $loans,
        ]);
    }
}
