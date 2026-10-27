<?php

use OWC\Api\ZorgNed\DTO\Document;

it('maps all fields from the API response', function () {
    $document = Document::fromArray([
        'omschrijving' => 'Beschikking',
        'omschrijvingclientportaal' => 'Uw beschikking',
        'inhoud' => base64_encode('content'),
        'mimetype' => 'application/pdf',
    ]);

    expect($document->omschrijving)->toBe('Beschikking')
        ->and($document->omschrijvingClientportaal)->toBe('Uw beschikking')
        ->and($document->mimetype)->toBe('application/pdf')
        ->and($document->getDecodedInhoud())->toBe('content');
});

it('throws when the inhoud is not valid base64', function () {
    Document::fromArray(['inhoud' => '!!not base64!!', 'mimetype' => 'application/pdf'])->getDecodedInhoud();
})->throws(UnexpectedValueException::class);
