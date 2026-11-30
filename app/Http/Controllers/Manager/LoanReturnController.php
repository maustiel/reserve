<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\Equipment;
use App\Models\Inspection;
use App\Models\Loan;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class LoanReturnController extends Controller
{
    public function index(): Response
    {
        $activeLoans = Loan::query()
            ->where('status', 'active')
            ->with(['equipment.category', 'user', 'inspections'])
            ->orderBy('due_at')
            ->get();

        return Inertia::render('manager/ReturnsIndex', [
            'activeLoans' => $activeLoans,
        ]);
    }

    public function store(Request $request, Loan $loan): RedirectResponse
    {
        $user = $request->user();
        if (! $user instanceof User) {
            abort(403);
        }

        if ($loan->status !== 'active') {
            return back()->withErrors([
                'loan' => 'Ce prêt n’est pas actif et ne peut pas être clôturé.',
            ]);
        }

        $request->validate([
            'condition' => ['required', 'in:good,worn,damaged'],
            'accessories' => ['nullable', 'string'],
            'notes' => ['nullable', 'string'],
            'photo' => ['required', 'image', 'max:5120'],
            'borrower_signed' => ['accepted'],
            'manager_signed' => ['accepted'],
        ]);

        $condition = $request->string('condition')->toString();
        $accessories = $request->filled('accessories') ? $request->string('accessories')->toString() : null;
        $notes = $request->filled('notes') ? $request->string('notes')->toString() : null;

        $photoPath = null;
        $photo = $request->file('photo');
        if ($photo instanceof UploadedFile) {
            $storedPath = $photo->store('inspections', 'public');
            $photoPath = is_string($storedPath) ? $storedPath : null;
        }

        DB::transaction(function () use ($loan, $condition, $accessories, $notes, $photoPath, $user): void {
            Inspection::create([
                'loan_id' => $loan->id,
                'type' => 'return',
                'condition' => $condition,
                'accessories' => $accessories,
                'notes' => $notes,
                'photo_path' => $photoPath,
                'borrower_signed' => true,
                'manager_signed' => true,
                'recorded_by' => $user->id,
            ]);

            $loan->update([
                'status' => 'returned',
                'returned_at' => now(),
            ]);

            // Règlement art. 7 : un appareil rendu abîmé passe automatiquement hors service
            $equipment = $loan->equipment;
            if ($equipment instanceof Equipment) {
                $newCondition = $condition === 'damaged' ? 'out_of_service' : $condition;
                $equipment->update(['condition' => $newCondition]);
            }
        });

        return redirect()->route('manager.returns.index');
    }
}
