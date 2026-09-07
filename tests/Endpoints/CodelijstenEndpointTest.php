<?php

use OWC\Api\ZorgNed\Client\InkijkClient;
use OWC\Api\ZorgNed\Tests\Fakes\FakeRequestClient;

it('maps the regeling codelijst into Regeling DTOs', function () {
    $httpClient = new FakeRequestClient();
    $httpClient->nextResponse = ['code' => 200, 'body' => json_encode([
        ['identificatie' => 'WMO', 'omschrijving' => 'Wet maatschappelijke ondersteuning'],
        ['identificatie' => 'JW', 'omschrijving' => 'Jeugdwet'],
    ])];
    $client = new InkijkClient($httpClient, 'https://tenant.zorgned.nl/webservices/api');

    $regelingen = $client->codelijsten()->regelingen();

    expect($regelingen)->toHaveCount(2)
        ->and($regelingen[0]->identificatie)->toBe('WMO');

    expect($httpClient->calls[0]['url'])->toBe('api/InkijkAPI/v1/codelijsten/regeling');
});

it('rejects an unknown codelijst name', function () {
    $client = new InkijkClient(new FakeRequestClient(), 'https://tenant.zorgned.nl/webservices/api');

    $client->codelijsten()->get('not-a-real-codelijst');
})->throws(InvalidArgumentException::class);
