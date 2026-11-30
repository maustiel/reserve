<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\Inspection;
use App\Models\Loan;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class HandoverController extends Controller
{
    public function index(): Response
    {
        $pendingLoans = Loan::query()
            ->where('status', 'requested')
            ->with(['equipment.category', 'user'])
            ->orderBy('requested_at')
            ->get()
            ->map(fn (Loan $loan): array => [
                'id' => $loan->id,
                'reference' => $loan->reference,
                'purpose' => $loan->purpose,
                'due_at' => Carbon::parse($loan->due_at)->toDateString(),
                'borrower_name' => $loan->user->name ?? '',
                'borrower_section' => $loan->user->section_or_service ?? '',
                'equipment_code' => $loan->equipment->inventory_code ?? '',
                'equipment_name' => $loan->equipment->name ?? '',
                'equipment_condition' => $loan->equipment->condition ?? 'good',
                'default_accessories' => $loan->equipment->default_accessories ?? '',
            ]);

        return Inertia::render('manager/HandoversIndex', [
            'pendingLoans' => $pendingLoans,
        ]);
    }

    public function store(Request $request, Loan $loan): RedirectResponse
    {
        $manager = $request->user();
        if (! $manager instanceof User) {
            abort(403);
        }

        if ($loan->status !== 'requested') {
            return back()->withErrors([
                'loan' => 'Ce prêt ne peut plus être remis.',
            ]);
        }

        $request->validate([
            'condition' => ['required', 'in:good,worn'],
            'accessories' => ['nullable', 'string', 'max:500'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'photo' => ['required', 'image', 'max:4096'],
            'borrower_signed' => ['accepted'],
            'manager_signed' => ['accepted'],
        ]);

        $photo = $request->file('photo');
        $photoPath = $photo instanceof UploadedFile
            ? $photo->store('inspections', 'public')
            : null;

        DB::transaction(function () use ($loan, $manager, $request, $photoPath): void {
            Inspection::create([
                'loan_id' => $loan->id,
                'type' => 'departure',
                'condition' => $request->string('condition')->toString(),
                'accessories' => $request->string('accessories')->toString() ?: null,
                'notes' => $request->string('notes')->toString() ?: null,
                'photo_path' => $photoPath,
                'borrower_signed' => true,
                'manager_signed' => true,
                'recorded_by' => $manager->id,
            ]);

            $loan->update([
                'status' => 'active',
                'handed_over_at' => now(),
            ]);
        });

        return redirect()->route('manager.handovers.index');
    }
}
