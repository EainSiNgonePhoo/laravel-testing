<?php

use App\Models\User;
it('show all ideas', function () {
    //given I'm signed in 
    $this->actingAs($user = User::factory()->create());
    // and i have one idea in the db
    $user->ideas()->create([
        'description' =>'Build a thing',
        'state' => 'pending',
    ]);
    //when i visit /idea
    visit('/ideas')
        ->assertSee('Build a thing');
    //i should see my own idea

});

it('show a single ideas', function () {
    //
});

it('show an edit form  to update form ideas', function () {
    //
});