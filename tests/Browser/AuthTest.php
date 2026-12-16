<?php

use App\Models\User;

it('register a user', function () {
    // when i visit the registration page
    visit('/register')
        ->fill('name', 'John Doe')
        ->fill('email', 'john@gmail.com')
        ->fill('password', 'password123')
        ->press('@register-button')
        ->assertPathIs('/ideas');
    expect(User::where('email', 'john@gmail.com')->exists())->toBe(true);
    $this->assertAuthenticated();
    // i fill out and submit the form
    // then i should have an account
    // And  i should be sign in
    // and i should be on the /ideas page
});
