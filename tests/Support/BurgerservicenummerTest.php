<?php

use OWC\Api\ZorgNed\Support\Burgerservicenummer;

it('keeps a 9-digit burgerservicenummer as is', function () {
    expect(Burgerservicenummer::normalize('123456789'))->toBe('123456789');
});

it('pads an 8-digit burgerservicenummer with a leading zero', function () {
    expect(Burgerservicenummer::normalize('12345678'))->toBe('012345678');
});

it('rejects an invalid burgerservicenummer', function (string $burgerservicenummer) {
    Burgerservicenummer::normalize($burgerservicenummer);
})->with([
    'too short' => ['1234567'],
    'too long' => ['1234567890'],
    'not only digits' => ['12345678a'],
    'empty' => [''],
])->throws(InvalidArgumentException::class);
