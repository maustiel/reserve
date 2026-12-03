<?php

namespace App\Http\Controllers\Borrower;

use App\Http\Controllers\Controller;
use App\Models\Inspection;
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

    public function show(Request $request, Loan $loan): Response
    {
        $user = $request->user();
        if (! $user instanceof User || $loan->user_id !== $user->id) {
            abort(403);
        }

        $loan->load(['equipment.category', 'user', 'inspections.recorder']);

        $departure = $loan->inspections->firstWhere('type', 'departure');
        $return = $loan->inspections->firstWhere('type', 'return');

        $formatInspection = static fn (?Inspection $inspection): ?array => $inspection instanceof Inspection ? [
            'condition' => $inspection->condition,
            'accessories' => $inspection->accessories,
            'notes' => $inspection->notes,
            'photo_url' => $inspection->photo_path !== null ? '/storage/'.$inspection->photo_path : null,
            'borrower_signed' => (bool) $inspection->borrower_signed,
            'manager_signed' => (bool) $inspection->manager_signed,
            'recorded_by' => $inspection->recorder->name,
            'recorded_at' => $inspection->created_at !== null
                ? Carbon::parse($inspection->created_at)->format('d/m/Y H:i')
                : null,
        ] : null;

        return Inertia::render('manager/LoanSheetShow', [
            'backUrl' => '/borrower/loans',
            'loan' => [
                'id' => $loan->id,
                'reference' => $loan->reference,
                'status' => $loan->status,
                'purpose' => $loan->purpose,
                'requested_at' => Carbon::parse($loan->requested_at)->format('d/m/Y H:i'),
                'handed_over_at' => $loan->handed_over_at !== null
                    ? Carbon::parse($loan->handed_over_at)->format('d/m/Y H:i')
                    : null,
                'due_at' => Carbon::parse($loan->due_at)->format('d/m/Y'),
                'returned_at' => $loan->returned_at !== null
                    ? Carbon::parse($loan->returned_at)->format('d/m/Y H:i')
                    : null,
                'borrower' => [
                    'name' => $loan->user->name,
                    'email' => $loan->user->email,
                    'phone' => $loan->user->phone,
                    'borrower_type' => $loan->user->borrower_type,
                    'section_or_service' => $loan->user->section_or_service,
                ],
                'equipment' => [
                    'inventory_code' => $loan->equipment->inventory_code,
                    'name' => $loan->equipment->name,
                    'category_name' => $loan->equipment->category->name,
                    'location' => $loan->equipment->location,
                ],
                'departure' => $formatInspection($departure instanceof Inspection ? $departure : null),
                'return' => $formatInspection($return instanceof Inspection ? $return : null),
            ],
        ]);
    }
}
