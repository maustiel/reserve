<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\Inspection;
use App\Models\Loan;
use Illuminate\Support\Carbon;
use Inertia\Inertia;
use Inertia\Response;

class LoanSheetController extends Controller
{
    public function index(): Response
    {
        $loans = Loan::query()
            ->with(['equipment.category', 'user'])
            ->latest('requested_at')
            ->get()
            ->map(fn (Loan $loan): array => [
                'id' => $loan->id,
                'reference' => $loan->reference,
                'status' => $loan->status,
                'due_at' => Carbon::parse($loan->due_at)->format('d/m/Y'),
                'borrower_name' => $loan->user->name,
                'equipment_code' => $loan->equipment->inventory_code,
                'equipment_name' => $loan->equipment->name,
                'category_name' => $loan->equipment->category->name,
            ]);

        return Inertia::render('manager/LoanSheetsIndex', [
            'loans' => $loans,
        ]);
    }

    public function show(Loan $loan): Response
    {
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
