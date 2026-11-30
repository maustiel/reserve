<?php

use App\Models\Category;
use App\Models\Equipment;
use App\Models\Inspection;
use App\Models\Loan;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;

test('un emprunteur voit uniquement ses propres prets', function () {
    $manon = User::factory()->create(['role' => 'borrower']);
    $autre = User::factory()->create(['role' => 'borrower']);
    $cat = Category::create(['name' => 'Caméra']);
    $cam1 = Equipment::create(['inventory_code' => 'CAM-01', 'category_id' => $cat->id, 'name' => 'Sony 1', 'condition' => 'good', 'location' => 'A.04']);
    $cam2 = Equipment::create(['inventory_code' => 'CAM-02', 'category_id' => $cat->id, 'name' => 'Sony 2', 'condition' => 'good', 'location' => 'A.04']);

    Loan::create(['reference' => '2026-201', 'equipment_id' => $cam1->id, 'user_id' => $manon->id, 'status' => 'requested', 'due_at' => now()->addDays(2)->toDateString()]);
    Loan::create(['reference' => '2026-202', 'equipment_id' => $cam2->id, 'user_id' => $autre->id, 'status' => 'requested', 'due_at' => now()->addDays(2)->toDateString()]);

    $this->actingAs($manon)
        ->get('/borrower/loans')
        ->assertOk()
        ->assertInertia(
            fn (Assert $page) => $page
                ->component('borrower/MyLoans')
                ->has('loans', 1)
                ->where('loans.0.reference', '2026-201')
        );
});

test('le responsable remet un appareil avec constat de depart et photo', function () {
    Storage::fake('public');

    $luc = User::factory()->create(['role' => 'manager']);
    $manon = User::factory()->create(['role' => 'borrower']);
    $cat = Category::create(['name' => 'Caméra']);
    $cam = Equipment::create(['inventory_code' => 'CAM-03', 'category_id' => $cat->id, 'name' => 'Sony HDR-CX405', 'condition' => 'good', 'location' => 'A.04']);

    $loan = Loan::create([
        'reference' => '2026-087',
        'equipment_id' => $cam->id,
        'user_id' => $manon->id,
        'status' => 'requested',
        'due_at' => now()->addDays(3)->toDateString(),
    ]);

    $this->actingAs($luc)
        ->post('/manager/handovers/'.$loan->id, [
            'condition' => 'good',
            'accessories' => '2 batteries, chargeur, carte SD 32 Go',
            'notes' => 'Rien a signaler',
            'photo' => UploadedFile::fake()->image('depart.jpg'),
            'borrower_signed' => true,
            'manager_signed' => true,
        ])
        ->assertRedirect('/manager/handovers');

    expect($loan->fresh()?->status)->toBe('active');
    expect($loan->fresh()?->handed_over_at)->not->toBeNull();

    $inspection = Inspection::query()->where('loan_id', $loan->id)->where('type', 'departure')->first();
    expect($inspection)->not->toBeNull();
    expect($inspection?->photo_path)->not->toBeNull();
    expect(Storage::disk('public')->exists((string) $inspection?->photo_path))->toBeTrue();
});

test('la remise est refusee sans la signature de l emprunteur', function () {
    Storage::fake('public');

    $luc = User::factory()->create(['role' => 'manager']);
    $manon = User::factory()->create(['role' => 'borrower']);
    $cat = Category::create(['name' => 'Caméra']);
    $cam = Equipment::create(['inventory_code' => 'CAM-04', 'category_id' => $cat->id, 'name' => 'GoPro Hero 11', 'condition' => 'good', 'location' => 'A.04']);

    $loan = Loan::create([
        'reference' => '2026-089',
        'equipment_id' => $cam->id,
        'user_id' => $manon->id,
        'status' => 'requested',
        'due_at' => now()->addDays(3)->toDateString(),
    ]);

    $this->actingAs($luc)
        ->post('/manager/handovers/'.$loan->id, [
            'condition' => 'good',
            'photo' => UploadedFile::fake()->image('depart.jpg'),
            'borrower_signed' => false,
            'manager_signed' => true,
        ])
        ->assertSessionHasErrors('borrower_signed');

    expect($loan->fresh()?->status)->toBe('requested');
});
