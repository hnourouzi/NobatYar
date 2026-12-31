<?php

use App\Models\User;

test('registration screen is unavailable', function () {
    $this->get('/register')
        ->assertNotFound();
});

test('new users cannot register', function () {
    $this->post('/register', [
        'name' => 'Test User',
        'phone' => '09121234567',
        'password' => 'password',
        'password_confirmation' => 'password',
    ])->assertNotFound();

    expect(User::query()->count())->toBe(0);
});
