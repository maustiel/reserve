<?php

use App\Models\User;

test('guests are redirected to the login page', function () {
    $response = $this->get(route('dashboard'));
    $response->assertRedirect(route('login'));
});

test('authenticated borrowers are redirected to the catalog', function () {
    $user = User::factory()->create(['role' => 'borrower']);
    $this->actingAs($user);

    $response = $this->get(route('dashboard'));
    $response->assertRedirect(route('borrower.catalog.index'));
});

test('authenticated managers are redirected to the manager dashboard', function () {
    $manager = User::factory()->create(['role' => 'manager']);
    $this->actingAs($manager);

    $response = $this->get(route('dashboard'));
    $response->assertRedirect(route('manager.dashboard'));
});
