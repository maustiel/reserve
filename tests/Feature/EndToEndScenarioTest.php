<?php

use App\Models\Category;
use App\Models\Equipment;
use App\Models\Loan;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;

test('scenario complet de bout en bout : Manon, Luc, retard, retour abime et Jonas', function () {
    Storage::fake('public');

    // Préparation des acteurs et du matériel de l'énoncé
    $luc = User::factory()->create(['name' => 'Luc Vandamme', 'role' => 'manager']);
    $manon = User::factory()->create(['name' => 'Manon Lejeune', 'role' => 'borrower', 'borrower_type' => 'student']);
    $mamadou = User::factory()->create(['name' => 'Mamadou Sow', 'role' => 'borrower', 'borrower_type' => 'student']);
    $jonas = User::factory()->create(['name' => 'Jonas Mertens', 'role' => 'borrower', 'borrower_type' => 'staff']);

    $cameras = Category::create(['name' => 'Caméra']);
    $portables = Category::create(['name' => 'Portable']);

    $cam03 = Equipment::create([
        'inventory_code' => 'CAM-03',
        'category_id' => $cameras->id,
        'name' => 'Sony HDR-CX405 + sacoche',
        'condition' => 'good',
        'location' => 'A.04',
    ]);

    $pc07 = Equipment::create([
        'inventory_code' => 'PC-07',
        'category_id' => $portables->id,
        'name' => 'Dell Latitude 5440',
        'condition' => 'good',
        'location' => 'A.04',
    ]);

    // PC-07 est déjà prêté à Mamadou jusqu'au lundi 7 décembre 2026
    Loan::create([
        'reference' => '2026-088',
        'equipment_id' => $pc07->id,
        'user_id' => $mamadou->id,
        'status' => 'active',
        'handed_over_at' => Carbon::parse('2026-12-02'),
        'due_at' => '2026-12-07',
    ]);

    // 1. Lundi 30 novembre : Manon demande CAM-03 jusqu'au jeudi 3 décembre
    $this->travelTo(Carbon::parse('2026-11-30'));
    $this->actingAs($manon)
        ->post('/borrower/loans', [
            'equipment_id' => $cam03->id,
            'due_at' => '2026-12-03',
            'purpose' => 'Filmer son projet',
        ])
        ->assertRedirect('/borrower/catalog');

    $loanManon = Loan::query()->where('equipment_id', $cam03->id)->firstOrFail();
    expect($loanManon->status)->toBe('requested');

    // 2. Mardi 1er décembre : Luc remet CAM-03 avec constat de départ + photo
    $this->travelTo(Carbon::parse('2026-12-01'));
    $this->actingAs($luc)
        ->post('/manager/handovers/'.$loanManon->id, [
            'condition' => 'good',
            'accessories' => '2 batteries, chargeur, carte SD 32 Go',
            'notes' => 'RAS',
            'photo' => UploadedFile::fake()->image('depart-cam03.jpg'),
            'borrower_signed' => true,
            'manager_signed' => true,
        ])
        ->assertRedirect('/manager/handovers');

    expect($loanManon->fresh()?->status)->toBe('active');

    // 3. Vendredi 4 décembre matin : CAM-03 n'est pas rendue -> 1 retard dans Caméra
    $this->travelTo(Carbon::parse('2026-12-04'));
    $this->actingAs($luc)
        ->get('/manager/dashboard')
        ->assertOk()
        ->assertInertia(
            fn (Assert $page) => $page
                ->where('stats.overdue_count', 1)
                ->where('overdueByCategory.0.category_name', 'Caméra')
                ->where('overdueByCategory.0.overdue_count', 1)
                ->where('overdueByCategory.1.category_name', 'Portable')
                ->where('overdueByCategory.1.overdue_count', 0)
        );

    // 4. Vendredi 4 décembre : Manon rapporte CAM-03 abîmée (écran rayé + batterie manquante)
    $this->actingAs($luc)
        ->post('/manager/returns/'.$loanManon->id, [
            'condition' => 'damaged',
            'accessories' => '1 batterie (1 manquante), chargeur, carte SD 32 Go',
            'notes' => 'Écran rayé et batterie manquante',
            'photo' => UploadedFile::fake()->image('retour-cam03.jpg'),
            'borrower_signed' => true,
            'manager_signed' => true,
        ])
        ->assertRedirect('/manager/returns');

    expect($loanManon->fresh()?->status)->toBe('returned')
        ->and($cam03->fresh()?->condition)->toBe('out_of_service');

    // 5. Même vendredi : Jonas demande PC-07 -> refusé avec la date du lundi 7 décembre
    $this->actingAs($jonas)
        ->post('/borrower/loans', [
            'equipment_id' => $pc07->id,
            'due_at' => '2026-12-04',
            'purpose' => 'Cours après-midi',
        ])
        ->assertSessionHasErrors([
            'equipment_id' => 'Cet appareil est déjà prêté. Il est attendu le lundi 7 décembre.',
        ]);

    // 6. Lundi 7 décembre : une fois CAM-03 réparée et remise en bon état, Jonas peut la demander
    $this->travelTo(Carbon::parse('2026-12-07'));
    $this->actingAs($luc)
        ->put('/manager/equipment/'.$cam03->id, [
            'inventory_code' => 'CAM-03',
            'category_id' => $cameras->id,
            'name' => 'Sony HDR-CX405 + sacoche',
            'condition' => 'good',
            'location' => 'A.04',
        ])
        ->assertRedirect('/manager/equipment');

    $this->actingAs($jonas)
        ->post('/borrower/loans', [
            'equipment_id' => $cam03->id,
            'due_at' => '2026-12-10',
            'purpose' => 'Démonstration en classe',
        ])
        ->assertRedirect('/borrower/catalog');

    $this->assertDatabaseHas('loans', [
        'equipment_id' => $cam03->id,
        'user_id' => $jonas->id,
        'status' => 'requested',
    ]);
});
