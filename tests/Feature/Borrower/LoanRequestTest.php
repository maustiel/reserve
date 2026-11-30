<?php

use App\Models\Category;
use App\Models\Equipment;
use App\Models\Loan;
use App\Models\User;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Carbon;

test('un emprunteur peut demander un appareil disponible aujourd hui', function () {
    $this->travelTo(Carbon::parse('2026-12-01'));

    $student = User::factory()->create(['role' => 'borrower', 'borrower_type' => 'student']);
    $category = Category::create(['name' => 'Caméra']);
    $camera = Equipment::create([
        'inventory_code' => 'CAM-03',
        'category_id' => $category->id,
        'name' => 'Sony HDR-CX405',
        'condition' => 'good',
        'location' => 'A.04',
    ]);

    $this->actingAs($student)
        ->post('/borrower/loans', [
            'equipment_id' => $camera->id,
            'due_at' => '2026-12-03',
            'purpose' => 'Filmer mon projet',
        ])
        ->assertRedirect('/borrower/catalog');

    $this->assertDatabaseHas('loans', [
        'equipment_id' => $camera->id,
        'user_id' => $student->id,
        'status' => 'requested',
    ]);
});

test('regle R1 : demande refusee avec la date exacte si l appareil est deja prete', function () {
    $this->travelTo(Carbon::parse('2026-12-04'));

    $mamadou = User::factory()->create(['name' => 'Mamadou Sow', 'role' => 'borrower', 'borrower_type' => 'student']);
    $jonas = User::factory()->create(['name' => 'Jonas Mertens', 'role' => 'borrower', 'borrower_type' => 'staff']);
    $category = Category::create(['name' => 'Portable']);
    $pc = Equipment::create([
        'inventory_code' => 'PC-07',
        'category_id' => $category->id,
        'name' => 'Dell Latitude 5440',
        'condition' => 'good',
        'location' => 'A.04',
    ]);

    Loan::create([
        'reference' => '2026-088',
        'equipment_id' => $pc->id,
        'user_id' => $mamadou->id,
        'status' => 'active',
        'purpose' => 'Projet web',
        'handed_over_at' => Carbon::parse('2026-12-02'),
        'due_at' => '2026-12-07',
    ]);

    $this->actingAs($jonas)
        ->post('/borrower/loans', [
            'equipment_id' => $pc->id,
            'due_at' => '2026-12-04',
            'purpose' => 'Cours après-midi',
        ])
        ->assertSessionHasErrors([
            'equipment_id' => 'Cet appareil est déjà prêté. Il est attendu le lundi 7 décembre.',
        ]);
});

test('un etudiant ne peut pas depasser 5 jours ouvrables', function () {
    $this->travelTo(Carbon::parse('2026-12-01'));

    $student = User::factory()->create(['role' => 'borrower', 'borrower_type' => 'student']);
    $category = Category::create(['name' => 'Arduino']);
    $item = Equipment::create([
        'inventory_code' => 'ARD-01',
        'category_id' => $category->id,
        'name' => 'Kit Arduino',
        'condition' => 'good',
        'location' => 'A.04',
    ]);

    $this->actingAs($student)
        ->post('/borrower/loans', [
            'equipment_id' => $item->id,
            'due_at' => '2026-12-15',
            'purpose' => 'Projet long',
        ])
        ->assertSessionHasErrors('due_at');
});

test('un emprunteur avec un pret en retard ne peut pas faire de nouvelle demande', function () {
    $this->travelTo(Carbon::parse('2026-12-04'));

    $student = User::factory()->create(['role' => 'borrower', 'borrower_type' => 'student']);
    $category = Category::create(['name' => 'Caméra']);
    $cam1 = Equipment::create([
        'inventory_code' => 'CAM-01',
        'category_id' => $category->id,
        'name' => 'Caméra 1',
        'condition' => 'good',
        'location' => 'A.04',
    ]);
    $cam2 = Equipment::create([
        'inventory_code' => 'CAM-02',
        'category_id' => $category->id,
        'name' => 'Caméra 2',
        'condition' => 'good',
        'location' => 'A.04',
    ]);

    Loan::create([
        'reference' => '2026-080',
        'equipment_id' => $cam1->id,
        'user_id' => $student->id,
        'status' => 'active',
        'purpose' => 'Projet',
        'due_at' => '2026-12-02',
    ]);

    $this->actingAs($student)
        ->post('/borrower/loans', [
            'equipment_id' => $cam2->id,
            'due_at' => '2026-12-07',
            'purpose' => 'Autre projet',
        ])
        ->assertSessionHasErrors('equipment_id');
});

test('concurrence : la base SQLite empeche deux prets ouverts simultanes sur le meme appareil', function () {
    $u1 = User::factory()->create(['role' => 'borrower']);
    $u2 = User::factory()->create(['role' => 'borrower']);
    $category = Category::create(['name' => 'Micro']);
    $mic = Equipment::create([
        'inventory_code' => 'MIC-01',
        'category_id' => $category->id,
        'name' => 'Rode',
        'condition' => 'good',
        'location' => 'A.04',
    ]);

    Loan::create([
        'reference' => '2026-100',
        'equipment_id' => $mic->id,
        'user_id' => $u1->id,
        'status' => 'requested',
        'due_at' => '2026-12-07',
    ]);

    expect(fn () => Loan::create([
        'reference' => '2026-101',
        'equipment_id' => $mic->id,
        'user_id' => $u2->id,
        'status' => 'requested',
        'due_at' => '2026-12-07',
    ]))->toThrow(UniqueConstraintViolationException::class);
});
