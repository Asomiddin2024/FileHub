<?php

use App\Models\User;
use Livewire\Volt\Volt as LivewireVolt;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\assertAuthenticated;
use function Pest\Laravel\assertGuest;
use function Pest\Laravel\get;

test('login screen can be rendered', function () {
    $response = get('/login');

    $response->assertStatus(200);
});

test('users can authenticate using the login screen', function () {
    $user = User::factory()->create([
        'login' => 'testuser',
        'is_active' => true,
    ]);

    $response = LivewireVolt::test('auth.login')
        ->set('login', $user->login)
        ->set('password', 'password')
        ->call('authenticate');

    $response
        ->assertHasNoErrors()
        ->assertRedirect(route('dashboard', absolute: false));

    assertAuthenticated();
});

test('users can not authenticate with invalid password', function () {
    $user = User::factory()->create([
        'login' => 'testuser',
        'is_active' => true,
    ]);

    $response = LivewireVolt::test('auth.login')
        ->set('login', $user->login)
        ->set('password', 'wrong-password')
        ->call('authenticate');

    $response->assertHasErrors('login');

    assertGuest();
});

test('users can logout', function () {
    $user = User::factory()->create([
        'login' => 'testuser',
        'is_active' => true,
    ]);

    $response = actingAs($user)->post('/logout');

    assertGuest();
    $response->assertRedirect('/');
});
