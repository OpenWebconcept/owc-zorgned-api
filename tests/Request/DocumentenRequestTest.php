<?php

use OWC\Api\ZorgNed\Request\DocumentRequest;
use OWC\Api\ZorgNed\Request\DocumentenRequest;

it('builds a valid documenten request payload', function () {
    expect((new DocumentenRequest('123456789', '0344'))->toArray())->toBe([
        'burgerservicenummer' => '123456789',
        'gemeentecode' => '0344',
    ]);
});

it('builds a valid document request payload', function () {
    expect((new DocumentRequest('123456789', '0344', 'DOC-1'))->toArray())->toBe([
        'burgerservicenummer' => '123456789',
        'gemeentecode' => '0344',
        'documentidentificatie' => 'DOC-1',
    ]);
});

it('rejects an invalid burgerservicenummer', function (callable $make) {
    $make();
})->with([
    'documenten' => [fn () => new DocumentenRequest('12', '0344')],
    'document' => [fn () => new DocumentRequest('12', '0344', 'DOC-1')],
])->throws(InvalidArgumentException::class);

it('rejects an invalid gemeentecode', function (callable $make) {
    $make();
})->with([
    'documenten' => [fn () => new DocumentenRequest('123456789', 'abcd')],
    'document' => [fn () => new DocumentRequest('123456789', 'abcd', 'DOC-1')],
])->throws(InvalidArgumentException::class);

it('rejects an empty documentidentificatie', function () {
    new DocumentRequest('123456789', '0344', ' ');
})->throws(InvalidArgumentException::class);

it('pads an 8-digit burgerservicenummer in the payload', function (callable $make) {
    expect($make()->toArray()['burgerservicenummer'])->toBe('012345678');
})->with([
    'documenten' => [fn () => new DocumentenRequest('12345678', '0344')],
    'document' => [fn () => new DocumentRequest('12345678', '0344', 'DOC-1')],
]);
