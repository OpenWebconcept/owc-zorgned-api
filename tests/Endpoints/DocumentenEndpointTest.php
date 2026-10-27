<?php

use OWC\Api\ZorgNed\DTO\Document;
use OWC\Api\ZorgNed\Client\InkijkClient;
use OWC\Api\ZorgNed\Request\DocumentRequest;
use OWC\Api\ZorgNed\Request\DocumentenRequest;
use OWC\Api\ZorgNed\Http\Errors\ResourceNotFoundError;
use OWC\Api\ZorgNed\Tests\Fakes\FakeRequestClient;

function makeDocumentenClientWithResponse(int $code, string $body): array
{
    $httpClient = new FakeRequestClient();
    $httpClient->nextResponse = ['code' => $code, 'body' => $body];

    return [new InkijkClient($httpClient, 'https://tenant.zorgned.nl/webservices/api'), $httpClient];
}

it('maps the documenten collection into Documentinfo DTOs', function () {
    [$client, $httpClient] = makeDocumentenClientWithResponse(200, json_encode([
        'documenten' => [
            [
                'documentidentificatie' => 'DOC-1',
                'datumDefinitief' => '2026-02-02T10:30:00',
                'omschrijving' => 'Beschikking',
                'bestandsnaam' => 'beschikking.pdf',
            ],
        ],
    ]));

    $documenten = $client->documenten()->forPerson(new DocumentenRequest('123456789', '0344'));

    expect($documenten)->toHaveCount(1)
        ->and($documenten[0]->documentidentificatie)->toBe('DOC-1')
        ->and($documenten[0]->bestandsnaam)->toBe('beschikking.pdf');

    expect($httpClient->calls[0]['method'])->toBe('POST')
        ->and($httpClient->calls[0]['url'])->toBe('InkijkAPI/v1/documenten')
        ->and(json_decode($httpClient->calls[0]['body'], true))->toBe([
            'burgerservicenummer' => '123456789',
            'gemeentecode' => '0344',
        ]);
});

it('returns an empty array when documenten is absent or null', function (string $body) {
    [$client] = makeDocumentenClientWithResponse(200, $body);

    expect($client->documenten()->forPerson(new DocumentenRequest('123456789', '0344')))->toBe([]);
})->with([
    'absent' => ['{}'],
    'null' => ['{"documenten": null}'],
]);

it('maps a single document including its content', function () {
    [$client, $httpClient] = makeDocumentenClientWithResponse(200, json_encode([
        'omschrijving' => 'Beschikking',
        'inhoud' => base64_encode('%PDF-1.4 fake'),
        'mimetype' => 'application/pdf',
    ]));

    $document = $client->documenten()->get(new DocumentRequest('123456789', '0344', 'DOC-1'));

    expect($document)->toBeInstanceOf(Document::class)
        ->and($document->mimetype)->toBe('application/pdf')
        ->and($document->omschrijving)->toBe('Beschikking')
        ->and($document->getDecodedInhoud())->toBe('%PDF-1.4 fake');

    expect($httpClient->calls[0]['url'])->toBe('InkijkAPI/v1/document')
        ->and(json_decode($httpClient->calls[0]['body'], true))->toBe([
            'burgerservicenummer' => '123456789',
            'gemeentecode' => '0344',
            'documentidentificatie' => 'DOC-1',
        ]);
});

it('throws ResourceNotFoundError when the document does not exist', function () {
    [$client] = makeDocumentenClientWithResponse(404, 'Not Found');

    $client->documenten()->get(new DocumentRequest('123456789', '0344', 'UNKNOWN'));
})->throws(ResourceNotFoundError::class);
