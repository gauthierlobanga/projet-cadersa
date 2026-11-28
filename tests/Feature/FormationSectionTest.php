<?php

use App\Models\Formation;

test('home formation section only shows active formations', function () {
    $activeFormation = Formation::factory()->create([
        'title' => 'Formation publique visible',
        'is_active' => true,
    ]);

    Formation::factory()->create([
        'title' => 'Formation inactive masquée',
        'is_active' => false,
    ]);

    $this->get('/')
        ->assertSuccessful()
        ->assertSee($activeFormation->title)
        ->assertDontSee('Formation inactive masquée');
});
