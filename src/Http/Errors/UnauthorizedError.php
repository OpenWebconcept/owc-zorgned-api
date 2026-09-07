<?php

declare(strict_types=1);

namespace OWC\Api\ZorgNed\Http\Errors;

use OWC\Api\ZorgNed\Http\RequestError;

/**
 * Thrown on a 401 response. Per the OpenAPI spec this covers three distinct
 * causes that are not distinguishable from the response alone: no client
 * certificate, an unknown user, or missing permissions ("geen rechten").
 */
class UnauthorizedError extends RequestError
{
}
