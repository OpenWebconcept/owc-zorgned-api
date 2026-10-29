<?php

use OWC\Api\ZorgNed\Request\AanvragenRequest;

it('builds a valid request payload with only the given fields', function () {
    $request = new AanvragenRequest('123456789', '0344', 'WMO');

    expect($request->toArray())->toBe([
        'burgerservicenummer' => '123456789',
        'gemeentecode' => '0344',
        'regeling' => 'WMO',
    ]);
});

it('rejects an invalid burgerservicenummer', function () {
    new AanvragenRequest('12', '0344');
})->throws(InvalidArgumentException::class);

it('rejects an invalid gemeentecode', function () {
    new AanvragenRequest('123456789', 'abcd');
})->throws(InvalidArgumentException::class);

it('pads an 8-digit burgerservicenummer in the payload', function () {
    expect((new AanvragenRequest('12345678', '0344'))->toArray()['burgerservicenummer'])->toBe('012345678');
});
