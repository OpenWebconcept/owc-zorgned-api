<?php

use OWC\Api\ZorgNed\Http\Response;
use OWC\Api\ZorgNed\Http\Errors\ForbiddenError;
use OWC\Api\ZorgNed\Http\Errors\UnauthorizedError;

it('uses the response body as the message when present', function () {
    $response = new Response(
        [],
        ['code' => 401],
        'Unauthorized - Geen toegang (geen certificaat, gebruiker onbekend, geen rechten)'
    );

    $error = UnauthorizedError::fromResponse($response);

    expect($error->getMessage())->toContain('geen certificaat')
        ->and($error->getCode())->toBe(401)
        ->and($error->getResponse())->toBe($response);
});

it('falls back to a default message per status when the body is empty', function () {
    $response = new Response([], ['code' => 403], '');

    $error = ForbiddenError::fromResponse($response);

    expect($error->getMessage())->toBe('Forbidden - Access is denied.');
});
