<?php

use Laravel\Fortify\Features;

test('email verification is not enabled', function () {
    expect(Features::enabled(Features::emailVerification()))->toBeFalse();
});
