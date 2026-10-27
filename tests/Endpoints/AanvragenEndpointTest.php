<?php

use OWC\Api\ZorgNed\Client\InkijkClient;
use OWC\Api\ZorgNed\Http\Errors\UnauthorizedError;
use OWC\Api\ZorgNed\Request\AanvragenRequest;
use OWC\Api\ZorgNed\Tests\Fakes\FakeRequestClient;

function makeClientWithResponse(int $code, string $body): array
{
    $httpClient = new FakeRequestClient();
    $httpClient->nextResponse = ['code' => $code, 'body' => $body];

    return [new InkijkClient($httpClient, 'https://tenant.zorgned.nl/webservices/api'), $httpClient];
}

it('maps the _embedded.aanvraag collection into Aanvraag DTOs', function () {
    [$client, $httpClient] = makeClientWithResponse(200, json_encode([
        '_embedded' => [
            'aanvraag' => [
                [
                    'identificatie' => 'AANVR-1',
                    'procesIdentificatie' => 'PROC-1',
                    'casusIdentificatie' => 'CASUS-1',
                    'regeling' => ['identificatie' => 'WMO', 'omschrijving' => 'Wmo'],
                    'hulpvraag' => ['datumRegistratie' => '2026-01-05'],
                ],
            ],
        ],
    ]));

    $aanvragen = $client->aanvragen()->forPerson(new AanvragenRequest('123456789', '0344'));

    expect($aanvragen)->toHaveCount(1)
        ->and($aanvragen[0]->identificatie)->toBe('AANVR-1');

    expect($httpClient->calls[0]['url'])->toBe('InkijkAPI/v1/aanvragen');
});

it('returns an empty array when _embedded is absent', function () {
    [$client] = makeClientWithResponse(200, json_encode(['_links' => []]));

    expect($client->aanvragen()->forPerson(new AanvragenRequest('123456789', '0344')))->toBe([]);
});

it('throws UnauthorizedError on a 401 response', function () {
    [$client] = makeClientWithResponse(
        401,
        'Unauthorized - Geen toegang (geen certificaat, gebruiker onbekend, geen rechten)'
    );

    $client->aanvragen()->forPerson(new AanvragenRequest('123456789', '0344'));
})->throws(UnauthorizedError::class);
