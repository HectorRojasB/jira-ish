<?php

use App\Models\User;

test('users can log in with valid credentials', function () {
    $user = User::factory()->create();

    $this->postJson('/api/auth/login', [
        'email' => $user->email,
        'password' => 'password',
    ])->assertOk()->assertJson(['two_factor' => false]);

    $this->assertAuthenticatedAs($user);
});

test('users cannot log in with an invalid password', function () {
    $user = User::factory()->create();

    $this->postJson('/api/auth/login', [
        'email' => $user->email,
        'password' => 'wrong-password',
    ])->assertUnprocessable()->assertJsonValidationErrors('email');

    $this->assertGuest();
});

test('login is throttled after five failed attempts', function () {
    $user = User::factory()->create();

    foreach (range(1, 5) as $_) {
        $this->postJson('/api/auth/login', ['email' => $user->email, 'password' => 'nope']);
    }

    $this->postJson('/api/auth/login', ['email' => $user->email, 'password' => 'nope'])
        ->assertTooManyRequests();
});

test('users can log out', function () {
    $user = User::factory()->create();

    $this->actingAs($user)->postJson('/api/auth/logout')->assertNoContent();

    $this->assertGuest('web');
});

test('the current user is returned to authenticated users', function () {
    $user = User::factory()->create();

    $this->actingAs($user)->getJson('/api/me')
        ->assertOk()
        ->assertJson(['id' => $user->id, 'email' => $user->email])
        ->assertJsonMissingPath('password');
});

test('guests cannot fetch the current user', function () {
    $this->getJson('/api/me')->assertUnauthorized();
});
