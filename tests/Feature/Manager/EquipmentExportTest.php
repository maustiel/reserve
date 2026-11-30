<?php

use App\Models\Category;
use App\Models\Equipment;
use App\Models\Loan;
use App\Models\User;

test('le responsable peut exporter l inventaire en csv', function () {
    $manager = User::factory()->create(['role' => 'manager']);
    $mamadou = User::factory()->create(['name' => 'Mamadou Sow', 'role' => 'borrower']);
    $cat = Category::create(['name' => 'Portable']);
    $pc = Equipment::create([
        'inventory_code' => 'PC-07',
        'category_id' => $cat->id,
        'name' => 'Dell Latitude 5440',
        'condition' => 'good',
        'location' => 'A.04',
    ]);

    Loan::create([
        'reference' => '2026-088',
        'equipment_id' => $pc->id,
        'user_id' => $mamadou->id,
        'status' => 'active',
        'due_at' => '2026-12-07',
    ]);

    $response = $this->actingAs($manager)->get('/manager/equipment/export');

    $response->assertOk();
    $content = $response->streamedContent();

    expect($content)
        ->toContain('"N° inventaire";Catégorie;Désignation')
        ->toContain('PC-07;Portable;"Dell Latitude 5440";bon;A.04;"Mamadou Sow";2026-12-07');
});

test('un emprunteur ne peut pas exporter l inventaire csv', function () {
    $borrower = User::factory()->create(['role' => 'borrower']);

    $this->actingAs($borrower)
        ->get('/manager/equipment/export')
        ->assertForbidden();
});
