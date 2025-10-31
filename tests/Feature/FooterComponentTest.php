<?php

use function Pest\Laravel\get;

test('footer displays copyright text', function () {
    $response = get('/login');

    $response->assertStatus(200)
             ->assertSee('All rights reserved');
});

test('footer displays current year', function () {
    $response = get('/login');

    $currentYear = date('Y');
    $response->assertStatus(200)
             ->assertSee($currentYear);
});

test('footer displays application name', function () {
    $appName = config('app.name', 'Domain Manager');
    $response = get('/login');

    $response->assertStatus(200)
             ->assertSee($appName);
});
