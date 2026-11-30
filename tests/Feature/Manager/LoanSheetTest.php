<?php

use App\Models\Category;
use App\Models\Equipment;
use App\Models\Inspection;
use App\Models\Loan;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

test('le responsable peut afficher la fiche de pret imprimable avec les deux constats', function () {
    $luc = User::factory()->create(['name' => 'Luc Vandamme', 'role' => 'manager']);
    $manon = User::factory()->create(['name' => 'Manon Lejeune', 'role' => 'borrower']);
    $cat = Category::create(['name' => 'Caméra']);
    $cam = Equipment::create([
        'inventory_code' => 'CAM-03',
        'category_id' => $cat->id,
        'name' => 'Sony HDR-CX405 + sacoche',
        'condition' => 'out_of_service',
        'location' => 'A.04',
    ]);

    $loan = Loan::create([
        'reference' => '2026-087',
        'equipment_id' => $cam->id,
        'user_id' => $manon->id,
        'status' => 'returned',
        'purpose' => 'Tournage projet',
        'handed_over_at' => '2026-12-01 09:00:00',
        'due_at' => '2026-12-03',
        'returned_at' => '2026-12-04 10:00:00',
    ]);

    Inspection::create([
        'loan_id' => $loan->id,
        'type' => 'departure',
        'condition' => 'good',
        'accessories' => '2 batteries',
        'photo_path' => 'inspections/depart.jpg',
        'borrower_signed' => true,
        'manager_signed' => true,
        'recorded_by' => $luc->id,
    ]);

    Inspection::create([
        'loan_id' => $loan->id,
        'type' => 'return',
        'condition' => 'damaged',
        'accessories' => '1 batterie manquante',
        'notes' => 'Ecran raye',
        'photo_path' => 'inspections/retour.jpg',
        'borrower_signed' => true,
        'manager_signed' => true,
        'recorded_by' => $luc->id,
    ]);

    $this->actingAs($luc)
        ->get('/manager/loans/'.$loan->id.'/sheet')
        ->assertOk()
        ->assertInertia(
            fn (Assert $page) => $page
                ->component('manager/LoanSheetShow')
                ->where('loan.reference', '2026-087')
                ->where('loan.departure.condition', 'good')
                ->where('loan.return.condition', 'damaged')
                ->where('loan.return.notes', 'Ecran raye')
        );
});

test('un emprunteur ne peut pas acceder aux fiches imprimables du responsable', function () {
    $student = User::factory()->create(['role' => 'borrower']);

    $this->actingAs($student)
        ->get('/manager/loans')
        ->assertForbidden();
});
