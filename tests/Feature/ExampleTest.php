<?php

test('guests are sent from home to the login page', function () {
    $this->get(route('home'))
        ->assertRedirect(route('login'));
});
