<?php

use App\Support\PersianDate;

it('converts a known gregorian date to jalali parts', function () {
    expect(PersianDate::toJalali('2024-03-20'))->toMatchArray([
        'year' => 1403,
        'month' => 1,
        'day' => 1,
    ]);
});

it('formats digits in persian', function () {
    expect(PersianDate::digits('09:30'))->toBe('۰۹:۳۰');
});
