<?php

use App\Models\Category;
use App\Models\Equipment;
use App\Models\Inspection;
use App\Models\Loan;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;

test('le responsable voit les prets actifs avec leur constat de depart', function () {
    $manager = User::factory()->create(['role' => 'manager']);
    $manon = User::factory()->create(['role' => 'borrower']);
    $cat = Category::create(['name' => 'Caméra']);
    $cam = Equipment::create(['inventory_code' => 'CAM-03', 'category_id' => $cat->id, 'name' => 'Sony', 'condition' => 'good', 'location' => 'A.04']);
    $loan = Loan::create([
        'reference' => '2026-087',
        'equipment_id' => $cam->id,
        'user_id' => $manon->id,
        'status' => 'active',
        'handed_over_at' => now()->subDays(2),
        'due_at' => '2026-12-03',
    ]);
    Inspection::create([
        'loan_id' => $loan->id,
        'type' => 'departure',
        'condition' => 'good',
        'accessories' => '2 batteries',
        'borrower_signed' => true,
        'manager_signed' => true,
        'recorded_by' => $manager->id,
    ]);

    $this->actingAs($manager)
        ->get('/manager/returns')
        ->assertOk()
        ->assertInertia(
            fn (Assert $page) => $page
                ->component('manager/ReturnsIndex')
                ->has('activeLoans', 1)
                ->has('activeLoans.0.inspections', 1)
        );
});

test('retour abime : clôt le pret, sauve la photo et passe l appareil hors service', function () {
    Storage::fake('public');

    $manager = User::factory()->create(['role' => 'manager']);
    $manon = User::factory()->create(['role' => 'borrower']);
    $cat = Category::create(['name' => 'Caméra']);
    $cam = Equipment::create(['inventory_code' => 'CAM-03', 'category_id' => $cat->id, 'name' => 'Sony', 'condition' => 'good', 'location' => 'A.04']);
    $loan = Loan::create([
        'reference' => '2026-087',
        'equipment_id' => $cam->id,
        'user_id' => $manon->id,
        'status' => 'active',
        'handed_over_at' => now()->subDays(3),
        'due_at' => '2026-12-03',
    ]);

    $this->actingAs($manager)
        ->post('/manager/returns/'.$loan->id, [
            'condition' => 'damaged',
            'accessories' => '1 batterie (1 manquante)',
            'notes' => 'Écran rayé et batterie manquante',
            'photo' => UploadedFile::fake()->image('retour.jpg'),
            'borrower_signed' => true,
            'manager_signed' => true,
        ])
        ->assertRedirect('/manager/returns');

    $loan->refresh();
    $cam->refresh();

    expect($loan->status)->toBe('returned')
        ->and($loan->returned_at)->not->toBeNull()
        ->and($cam->condition)->toBe('out_of_service');

    $returnInspection = $loan->inspections()->where('type', 'return')->first();
    expect($returnInspection)->not->toBeNull();
    Storage::disk('public')->assertExists((string) $returnInspection?->photo_path);
});

test('le retour echoue sans photo ou sans signature de l emprunteur', function () {
    $manager = User::factory()->create(['role' => 'manager']);
    $manon = User::factory()->create(['role' => 'borrower']);
    $cat = Category::create(['name' => 'Caméra']);
    $cam = Equipment::create(['inventory_code' => 'CAM-03', 'category_id' => $cat->id, 'name' => 'Sony', 'condition' => 'good', 'location' => 'A.04']);
    $loan = Loan::create([
        'reference' => '2026-087',
        'equipment_id' => $cam->id,
        'user_id' => $manon->id,
        'status' => 'active',
        'due_at' => '2026-12-03',
    ]);

    $this->actingAs($manager)
        ->post('/manager/returns/'.$loan->id, [
            'condition' => 'damaged',
            'borrower_signed' => false,
            'manager_signed' => true,
        ])
        ->assertSessionHasErrors(['photo', 'borrower_signed']);
});

test('un emprunteur ne peut pas acceder aux retours', function () {
    $borrower = User::factory()->create(['role' => 'borrower']);

    $this->actingAs($borrower)
        ->get('/manager/returns')
        ->assertForbidden();
});
