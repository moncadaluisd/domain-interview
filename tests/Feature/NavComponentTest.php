<?php

use App\Models\User;
use function Pest\Laravel\actingAs;
use function Pest\Laravel\get;

test('navigation displays login and register links for guests', function () {
    $response = get('/login');

    $response->assertStatus(200)
             ->assertSee('Login')
             ->assertSee('Register');
});

test('navigation displays application name and logo', function () {
    $appName = config('app.name', 'Domain Manager');
    $response = get('/login');

    $response->assertStatus(200)
             ->assertSee($appName)
             ->assertSee('images/icon.png');
});

test('navigation displays dashboard link for authenticated users', function () {
    $user = User::factory()->create();

    $response = actingAs($user)->get('/dashboard');

    $response->assertSee('Dashboard')
             ->assertSee('Plans')
             ->assertSee('Logout');
});

test('navigation does not display login link for authenticated users', function () {
    $user = User::factory()->create();

    $response = actingAs($user)->get('/dashboard');

    $response->assertDontSee('Login')
             ->assertDontSee('Register');
});

test('navigation displays users link for admin users', function () {
    $admin = User::factory()->create(['is_admin' => true]);

    $response = actingAs($admin)->get('/dashboard');

    $response->assertSee('Users');
});
