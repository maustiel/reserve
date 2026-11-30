<?php

use App\Models\Category;
use App\Models\Equipment;
use App\Models\Loan;
use App\Models\User;
use Illuminate\Support\Carbon;
use Inertia\Testing\AssertableInertia as Assert;

test('le tableau de bord compte les retards par categorie', function () {
    $luc = User::factory()->create(['role' => 'manager']);
    $manon = User::factory()->create(['role' => 'borrower']);
    $cameras = Category::create(['name' => 'Caméra']);
    $portables = Category::create(['name' => 'Portable']);

    $cam = Equipment::create(['inventory_code' => 'CAM-03', 'category_id' => $cameras->id, 'name' => 'Sony', 'condition' => 'good', 'location' => 'A.04']);
    $pc = Equipment::create(['inventory_code' => 'PC-01', 'category_id' => $portables->id, 'name' => 'ThinkPad', 'condition' => 'good', 'location' => 'A.04']);

    // CAM-03 en retard
    Loan::create([
        'reference' => '2026-087',
        'equipment_id' => $cam->id,
        'user_id' => $manon->id,
        'status' => 'active',
        'handed_over_at' => now()->subDays(4),
        'due_at' => now()->subDay()->toDateString(),
    ]);

    // PC-01 dans les temps
    Loan::create([
        'reference' => '2026-088',
        'equipment_id' => $pc->id,
        'user_id' => $manon->id,
        'status' => 'active',
        'handed_over_at' => now()->subDay(),
        'due_at' => now()->addDays(2)->toDateString(),
    ]);

    $this->actingAs($luc)
        ->get('/manager/dashboard')
        ->assertOk()
        ->assertInertia(
            fn (Assert $page) => $page
                ->component('manager/DashboardIndex')
                ->where('stats.overdue_count', 1)
                ->where('overdueByCategory.0.category_name', 'Caméra')
                ->where('overdueByCategory.0.overdue_count', 1)
                ->where('overdueByCategory.1.category_name', 'Portable')
                ->where('overdueByCategory.1.overdue_count', 0)
        );
});

test('un pret actif peut etre prolonge une seule fois de 5 jours ouvrables pour un etudiant', function () {
    $luc = User::factory()->create(['role' => 'manager']);
    $manon = User::factory()->create(['role' => 'borrower', 'borrower_type' => 'student']);
    $cat = Category::create(['name' => 'Caméra']);
    $cam = Equipment::create(['inventory_code' => 'CAM-01', 'category_id' => $cat->id, 'name' => 'Sony', 'condition' => 'good', 'location' => 'A.04']);

    $initialDue = now()->addDays(2)->startOfDay();
    $expectedNewDue = $initialDue->copy()->addWeekdays(5)->toDateString();

    $loan = Loan::create([
        'reference' => '2026-401',
        'equipment_id' => $cam->id,
        'user_id' => $manon->id,
        'status' => 'active',
        'handed_over_at' => now(),
        'due_at' => $initialDue->toDateString(),
    ]);

    // 1re prolongation : acceptée
    $this->actingAs($luc)
        ->post('/manager/loans/'.$loan->id.'/extend')
        ->assertRedirect('/manager/dashboard');

    expect($loan->fresh()?->extended_once)->toBeTrue();
    expect(Carbon::parse($loan->fresh()?->due_at)->toDateString())->toBe($expectedNewDue);

    // 2e prolongation : refusée (art. 5)
    $this->actingAs($luc)
        ->post('/manager/loans/'.$loan->id.'/extend')
        ->assertSessionHasErrors('loan');
});

test('un pret deja en retard ne peut pas etre prolonge', function () {
    $luc = User::factory()->create(['role' => 'manager']);
    $manon = User::factory()->create(['role' => 'borrower']);
    $cat = Category::create(['name' => 'Arduino']);
    $ard = Equipment::create(['inventory_code' => 'ARD-01', 'category_id' => $cat->id, 'name' => 'Uno R4', 'condition' => 'good', 'location' => 'A.04']);

    $loan = Loan::create([
        'reference' => '2026-402',
        'equipment_id' => $ard->id,
        'user_id' => $manon->id,
        'status' => 'active',
        'handed_over_at' => now()->subDays(5),
        'due_at' => now()->subDay()->toDateString(),
    ]);

    $this->actingAs($luc)
        ->post('/manager/loans/'.$loan->id.'/extend')
        ->assertSessionHasErrors('loan');

    expect($loan->fresh()?->extended_once)->toBeFalse();
});
