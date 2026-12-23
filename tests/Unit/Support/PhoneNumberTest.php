<?php

use App\Support\PhoneNumber;

it('normalizes persian digits and country prefixes', function () {
    expect(PhoneNumber::normalize('۰۹۱۲۱۲۳۴۵۶۷'))->toBe('09121234567')
        ->and(PhoneNumber::normalize('+989121234567'))->toBe('09121234567')
        ->and(PhoneNumber::normalize('0912 123 4567'))->toBe('09121234567');
});
