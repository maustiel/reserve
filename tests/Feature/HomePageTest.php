<?php

use App\Models\Category;
use App\Models\Equipment;
use Inertia\Testing\AssertableInertia as Assert;

test('la page d accueil affiche le nombre d appareils disponibles', function () {
    $category = Category::create(['name' => 'Caméra']);

    Equipment::create([
        'inventory_code' => 'CAM-01',
        'category_id' => $category->id,
        'name' => 'Sony HDR-CX405',
        'condition' => 'good',
        'location' => 'A.04',
    ]);

    Equipment::create([
        'inventory_code' => 'CAM-02',
        'category_id' => $category->id,
        'name' => 'Sony HS',
        'condition' => 'out_of_service',
        'location' => 'Atelier',
    ]);

    $this->get('/')
        ->assertOk()
        ->assertInertia(
            fn (Assert $page) => $page
                ->component('public/Home')
                ->where('availableCount', 1)
                ->where('categoriesCount', 1)
                ->has('featuredEquipment', 1)
                ->where('featuredEquipment.0.inventory_code', 'CAM-01')
                ->where('featuredEquipment.0.category', 'Caméra')
        );
});
