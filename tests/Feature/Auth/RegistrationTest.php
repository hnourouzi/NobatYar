<?php

use App\Models\User;

test('registration screen can be rendered', function () {
    $response = $this->get(route('register'));

    $response->assertOk()
        ->assertSee('شماره تلفن');
});

test('new users can register', function () {
    $response = $this->post(route('register.store'), [
        'name' => 'علی رضایی',
        'phone' => '09121234567',
        'password' => 'password',
        'password_confirmation' => 'password',
    ]);

    $user = User::query()->where('phone', '09121234567')->first();

    $response->assertSessionHasNoErrors()
        ->assertRedirect(route('dashboard', absolute: false));

    expect($user)->not->toBeNull()
        ->and($user->name)->toBe('علی رضایی');

    $this->assertAuthenticated();
});
